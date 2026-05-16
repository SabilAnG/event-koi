<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    use HasFactory;

    protected $fillable = ['judge_id', 'registration_item_id', 'score_category_id', 'score', 'notes', 'scored_at'];

    protected $casts = [
        'score'     => 'decimal:2',
        'scored_at' => 'datetime',
    ];

    public function judge(): BelongsTo
    {
        return $this->belongsTo(Judge::class);
    }

    public function registrationItem(): BelongsTo
    {
        return $this->belongsTo(RegistrationItem::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ScoreCategory::class, 'score_category_id');
    }
}
