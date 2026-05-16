<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    public function findByReference(string $reference)
    {
        return $this->query()
            ->where('reference', $reference)
            ->orWhere('provider_transaction_id', $reference)
            ->first();
    }
}
