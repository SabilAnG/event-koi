<?php

namespace App\Repositories\Contracts;

interface ScoreRepositoryInterface extends BaseRepositoryInterface
{
    public function forRegistrationItem(int $registrationItemId);

    public function aggregateForItem(int $registrationItemId): float;
}
