<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface EventRepositoryInterface extends BaseRepositoryInterface
{
    public function upcoming(int $limit = 10): Collection;

    public function findBySlug(string $slug);
}
