<?php

namespace App\Repositories\Contracts;

interface JudgeRepositoryInterface extends BaseRepositoryInterface
{
    public function assignedToEvent(int $eventId);
}
