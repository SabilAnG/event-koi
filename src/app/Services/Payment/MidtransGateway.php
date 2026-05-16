<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransGateway implements PaymentGatewayInterface
{
    public function __construct()
    {
        Config::$serverKey    = (string) config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized  = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds        = (bool) config('services.midtrans.is_3ds');
    }

    public function createCharge(Invoice $invoice, array $options = []): array
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $invoice->number,
                'gross_amount' => (int) $invoice->total,
            ],
            'customer_details' => [
                'first_name' => $invoice->user?->name,
                'email'      => $invoice->user?->email,
                'phone'      => $invoice->user?->phone,
            ],
        ];

        try {
            $snap = Snap::createTransaction($params);
            return [
                'token'        => $snap->token ?? null,
                'redirect_url' => $snap->redirect_url ?? null,
            ];
        } catch (\Throwable $e) {
            Log::error('Midtrans createCharge failed', ['msg' => $e->getMessage()]);
            return ['error' => $e->getMessage()];
        }
    }

    public function handleWebhook(array $payload): ?Payment
    {
        $reference = $payload['order_id'] ?? null;
        if (! $reference) {
            return null;
        }

        $invoice = Invoice::where('number', $reference)->first();
        if (! $invoice) {
            return null;
        }

        $statusMap = [
            'capture'    => PaymentStatus::Success,
            'settlement' => PaymentStatus::Success,
            'pending'    => PaymentStatus::Pending,
            'deny'       => PaymentStatus::Failed,
            'cancel'     => PaymentStatus::Failed,
            'expire'     => PaymentStatus::Expired,
            'failure'    => PaymentStatus::Failed,
            'refund'     => PaymentStatus::Refunded,
        ];

        $rawStatus = $payload['transaction_status'] ?? 'pending';
        $status    = $statusMap[$rawStatus] ?? PaymentStatus::Pending;

        return Payment::updateOrCreate(
            ['provider_transaction_id' => $payload['transaction_id'] ?? $reference],
            [
                'invoice_id' => $invoice->id,
                'reference'  => $reference,
                'amount'     => (float) ($payload['gross_amount'] ?? $invoice->total),
                'status'     => $status,
                'paid_at'    => $status === PaymentStatus::Success ? now() : null,
                'payload'    => $payload,
            ]
        );
    }
}
