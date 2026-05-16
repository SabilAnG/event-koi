<?php

namespace App\Repositories;

use App\Models\Contestant;
use App\Repositories\Contracts\ContestantRepositoryInterface;

class ContestantRepository extends BaseRepository implements ContestantRepositoryInterface
{
    public function __construct(Contestant $model)
    {
        parent::__construct($model);
    }

    public function forUser(int $userId)
    {
        return $this->query()->where('user_id', $userId)->latest()->get();
    }
}
