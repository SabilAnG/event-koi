<?php

namespace App\Console\Commands;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireUnpaidRegistrations extends Command
{
    protected $signature = 'registrations:expire-unpaid
                            {--dry-run : Tampilkan saja tanpa mengubah data}';

    protected $description = 'Tandai pendaftaran kadaluarsa kalau melewati 24 jam tanpa upload bukti transfer';

    public function handle(): int
    {
        $now = now();
        $dryRun = (bool) $this->option('dry-run');

        // Cari invoice unpaid yang sudah lewat due_date,
        // dan TIDAK punya payment pending (kalau peserta sudah upload bukti, tunggu admin)
        $invoices = Invoice::query()
            ->where('status', InvoiceStatus::Unpaid->value)
            ->where('due_date', '<', $now)
            ->whereDoesntHave('payments', function ($q) {
                $q->where('status', PaymentStatus::Pending->value);
            })
            ->with('registration')
            ->get();

        if ($invoices->isEmpty()) {
            $this->info('Tidak ada invoice yang perlu di-expire.');
            return self::SUCCESS;
        }

        $this->info(($dryRun ? '[DRY RUN] ' : '').'Memproses '.$invoices->count().' invoice...');

        $count = 0;
        foreach ($invoices as $invoice) {
            $reg = $invoice->registration;
            $this->line("  - Invoice {$invoice->number} (due {$invoice->due_date->format('Y-m-d H:i')}) → expired");

            if ($dryRun) continue;

            DB::transaction(function () use ($invoice, $reg) {
                $invoice->update([
                    'status' => InvoiceStatus::Expired->value,
                ]);

                if ($reg) {
                    $previousStatus = $reg->status?->value ?? $reg->status;
                    $reg->update([
                        'status'         => RegistrationStatus::Expired->value,
                        'payment_status' => 'expired',
                    ]);
                    $reg->statusLogs()->create([
                        'from_status' => is_string($previousStatus) ? $previousStatus : 'pending',
                        'to_status'   => RegistrationStatus::Expired->value,
                        'user_id'     => null,
                        'note'        => 'Otomatis dibatalkan: tidak melakukan pembayaran dalam 1×24 jam.',
                    ]);
                }
            });
            $count++;
        }

        $this->newLine();
        $this->info(($dryRun ? '[DRY RUN] ' : '').$count.' pendaftaran di-expire.');
        return self::SUCCESS;
    }
}
