<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScoreCategory extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'name', 'code', 'max_score', 'weight', 'sort_order'];

    protected $casts = [
        'max_score' => 'decimal:2',
        'weight'    => 'decimal:2',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
