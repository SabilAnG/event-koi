<?php

namespace App\Services\Contracts;

use App\Models\Invoice;
use App\Models\Payment;

interface PaymentGatewayInterface
{
    public function createCharge(Invoice $invoice, array $options = []): array;

    public function handleWebhook(array $payload): ?Payment;
}
