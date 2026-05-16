<?php

namespace App\Repositories\Contracts;

interface RegistrationRepositoryInterface extends BaseRepositoryInterface
{
    public function findByInvoice(string $invoiceNumber);
}
