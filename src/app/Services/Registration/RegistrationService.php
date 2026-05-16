<?php

namespace App\Services\Registration;

use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Registration;
use App\Models\RegistrationItem;
use App\Models\User;
use App\Repositories\Contracts\RegistrationRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationService
{
    public function __construct(protected RegistrationRepositoryInterface $repository)
    {
    }

    public function create(User $user, Event $event, array $items): Registration
    {
        return DB::transaction(function () use ($user, $event, $items) {
            $registration = Registration::create([
                'event_id'       => $event->id,
                'user_id'        => $user->id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'status'         => RegistrationStatus::Draft,
                'payment_status' => 'unpaid',
                'registered_at'  => now(),
            ]);

            $total = 0.0;
            foreach ($items as $item) {
                // Auto-fetch fee from event category if not provided
                $fee = (float) ($item['fee'] ?? 0);
                if ($fee === 0.0 && ! empty($item['event_category_id'])) {
                    $cat = \App\Models\EventCategory::find($item['event_category_id']);
                    $fee = (float) ($cat?->fee ?? $event->entry_fee ?? 0);
                }
                if ($fee === 0.0) {
                    $fee = (float) ($event->entry_fee ?? 0);
                }

                $regItem = RegistrationItem::create([
                    'registration_id'      => $registration->id,
                    'contestant_id'        => $item['contestant_id'],
                    'event_category_id'    => $item['event_category_id'] ?? null,
                    'contestant_class_id'  => $item['contestant_class_id'] ?? null,
                    'fee'                  => $fee,
                ]);
                $total += (float) ($regItem->fee ?? 0);
            }

            $registration->update(['total_amount' => $total]);

            Invoice::create([
                'number'          => $this->generateInvoiceNumber('INV'),
                'registration_id' => $registration->id,
                'user_id'         => $user->id,
                'subtotal'        => $total,
                'total'           => $total,
                'status'          => InvoiceStatus::Unpaid,
                'due_date'        => now()->addDay(),
            ]);

            return $registration->fresh(['items', 'invoice']);
        });
    }

    public function submit(Registration $registration): Registration
    {
        $registration->update(['status' => RegistrationStatus::Pending]);
        $registration->statusLogs()->create([
            'from_status' => RegistrationStatus::Draft->value,
            'to_status'   => RegistrationStatus::Pending->value,
            'user_id'     => auth()->id(),
        ]);
        return $registration;
    }

    public function approve(Registration $registration, User $approver): Registration
    {
        $registration->update([
            'status'      => RegistrationStatus::Approved,
            'approved_at' => now(),
            'approved_by' => $approver->id,
        ]);
        $registration->statusLogs()->create([
            'from_status' => RegistrationStatus::Pending->value,
            'to_status'   => RegistrationStatus::Approved->value,
            'user_id'     => $approver->id,
        ]);
        return $registration;
    }

    public function reject(Registration $registration, User $actor, ?string $note = null): Registration
    {
        $registration->update(['status' => RegistrationStatus::Rejected]);
        $registration->statusLogs()->create([
            'from_status' => RegistrationStatus::Pending->value,
            'to_status'   => RegistrationStatus::Rejected->value,
            'user_id'     => $actor->id,
            'note'        => $note,
        ]);
        return $registration;
    }

    protected function generateInvoiceNumber(string $prefix = null): string
    {
        $prefix = $prefix ?: config('koi.app.registration_prefix', 'REG');
        return $prefix.'-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }
}
