<?php

namespace App\Repositories;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Repositories\Contracts\EventRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class EventRepository extends BaseRepository implements EventRepositoryInterface
{
    public function __construct(Event $model)
    {
        parent::__construct($model);
    }

    public function upcoming(int $limit = 10): Collection
    {
        return Cache::remember("events:upcoming:{$limit}", now()->addMinutes(5), function () use ($limit) {
            return $this->query()
                ->with('venue')
                ->whereIn('status', [EventStatus::Published->value, EventStatus::Ongoing->value])
                ->where('start_date', '>=', now()->startOfDay())
                ->orderBy('start_date')
                ->limit($limit)
                ->get();
        });
    }

    public function findBySlug(string $slug)
    {
        return Cache::remember("event:slug:{$slug}", now()->addMinutes(10), function () use ($slug) {
            return $this->query()->with('venue')->where('slug', $slug)->first();
        });
    }

    protected function applyFilters(Builder $query, array $filters): Builder
    {
        $query->with('venue');

        if (! empty($filters['search'])) {
            $query->where('title', 'like', '%'.$filters['search'].'%');
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['venue_id'])) {
            $query->where('venue_id', $filters['venue_id']);
        }
        if (! empty($filters['from'])) {
            $query->where('start_date', '>=', $filters['from']);
        }
        if (! empty($filters['to'])) {
            $query->where('end_date', '<=', $filters['to']);
        }
        return $query;
    }
}
