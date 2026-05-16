<?php

namespace App\Repositories;

use App\Models\Judge;
use App\Repositories\Contracts\JudgeRepositoryInterface;

class JudgeRepository extends BaseRepository implements JudgeRepositoryInterface
{
    public function __construct(Judge $model)
    {
        parent::__construct($model);
    }

    public function assignedToEvent(int $eventId)
    {
        return $this->query()
            ->whereHas('assignments', fn ($q) => $q->where('event_id', $eventId))
            ->with('user')
            ->get();
    }
}
