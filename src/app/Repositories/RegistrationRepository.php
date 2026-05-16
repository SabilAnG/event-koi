<?php

namespace App\Repositories;

use App\Models\Registration;
use App\Repositories\Contracts\RegistrationRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

class RegistrationRepository extends BaseRepository implements RegistrationRepositoryInterface
{
    public function __construct(Registration $model)
    {
        parent::__construct($model);
    }

    public function findByInvoice(string $invoiceNumber)
    {
        return $this->query()->where('invoice_number', $invoiceNumber)->first();
    }

    protected function applyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['event_id'])) {
            $query->where('event_id', $filters['event_id']);
        }
        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }
        return $query;
    }
}
