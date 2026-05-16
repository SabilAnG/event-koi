<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeagueRanking extends Model
{
    use HasFactory;

    protected $fillable = ['league_season_id', 'contestant_id', 'total_points', 'rank', 'meta'];

    protected $casts = [
        'total_points' => 'decimal:2',
        'meta'         => 'array',
    ];

    public function season(): BelongsTo
    {
        return $this->belongsTo(LeagueSeason::class, 'league_season_id');
    }

    public function contestant(): BelongsTo
    {
        return $this->belongsTo(Contestant::class);
    }
}
