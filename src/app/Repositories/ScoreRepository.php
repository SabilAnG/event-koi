<?php

namespace App\Repositories;

use App\Models\Score;
use App\Repositories\Contracts\ScoreRepositoryInterface;

class ScoreRepository extends BaseRepository implements ScoreRepositoryInterface
{
    public function __construct(Score $model)
    {
        parent::__construct($model);
    }

    public function forRegistrationItem(int $registrationItemId)
    {
        return $this->query()
            ->where('registration_item_id', $registrationItemId)
            ->with(['judge.user', 'category'])
            ->get();
    }

    public function aggregateForItem(int $registrationItemId): float
    {
        return (float) $this->query()
            ->selectRaw('SUM(scores.score * COALESCE(sc.weight, 1)) as weighted')
            ->leftJoin('score_categories as sc', 'sc.id', '=', 'scores.score_category_id')
            ->where('registration_item_id', $registrationItemId)
            ->value('weighted');
    }
}
