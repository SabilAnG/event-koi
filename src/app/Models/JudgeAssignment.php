<?php

namespace App\Models;

use App\Enums\JudgeRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JudgeAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['judge_id', 'event_id', 'event_category_id', 'role'];

    protected $casts = ['role' => JudgeRole::class];

    public function judge(): BelongsTo
    {
        return $this->belongsTo(Judge::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class);
    }
}
