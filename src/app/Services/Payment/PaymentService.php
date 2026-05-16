<?php

namespace App\Services\Payment;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(protected PaymentGatewayInterface $gateway)
    {
    }

    public function charge(Invoice $invoice, array $options = []): array
    {
        return $this->gateway->createCharge($invoice, $options);
    }

    public function handleWebhook(array $payload): ?Payment
    {
        return DB::transaction(function () use ($payload) {
            $payment = $this->gateway->handleWebhook($payload);
            if (! $payment) {
                return null;
            }
            $this->reconcileInvoice($payment);
            return $payment;
        });
    }

    protected function reconcileInvoice(Payment $payment): void
    {
        $invoice = $payment->invoice;
        if (! $invoice) {
            return;
        }

        $totalPaid = (float) $invoice->payments()->where('status', PaymentStatus::Success)->sum('amount');

        if ($totalPaid >= (float) $invoice->total) {
            $invoice->update(['status' => InvoiceStatus::Paid, 'paid_at' => now()]);
            $invoice->registration?->update([
                'payment_status' => 'paid',
                'paid_amount'    => $totalPaid,
            ]);
        } elseif ($totalPaid > 0) {
            $invoice->registration?->update([
                'payment_status' => 'partial',
                'paid_amount'    => $totalPaid,
            ]);
        }
    }
}
