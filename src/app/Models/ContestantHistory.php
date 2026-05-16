<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContestantHistory extends Model
{
    use HasFactory;

    protected $fillable = ['contestant_id', 'event_id', 'rank', 'award', 'total_score', 'meta'];

    protected $casts = [
        'total_score' => 'decimal:2',
        'meta'        => 'array',
    ];

    public function contestant(): BelongsTo
    {
        return $this->belongsTo(Contestant::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
