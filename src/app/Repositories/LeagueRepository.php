<?php

namespace App\Repositories;

use App\Models\League;
use App\Repositories\Contracts\LeagueRepositoryInterface;

class LeagueRepository extends BaseRepository implements LeagueRepositoryInterface
{
    public function __construct(League $model)
    {
        parent::__construct($model);
    }
}
