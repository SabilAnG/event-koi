<?php

namespace App\Repositories\Contracts;

interface ContestantRepositoryInterface extends BaseRepositoryInterface
{
    public function forUser(int $userId);
}
