<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeagueSeason extends Model
{
    use HasFactory;

    protected $fillable = ['league_id', 'name', 'starts_on', 'ends_on', 'status'];

    protected $casts = [
        'starts_on' => 'date',
        'ends_on'   => 'date',
    ];

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(LeagueEvent::class);
    }

    public function points(): HasMany
    {
        return $this->hasMany(LeaguePoint::class);
    }

    public function rankings(): HasMany
    {
        return $this->hasMany(LeagueRanking::class);
    }
}
