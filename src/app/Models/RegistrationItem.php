<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RegistrationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id', 'contestant_id',
        'event_category_id', 'contestant_class_id',
        'queue_number', 'status', 'fee', 'meta',
        'checked_in_at', 'checked_in_by',
    ];

    protected $casts = [
        'fee'           => 'decimal:2',
        'meta'          => 'array',
        'checked_in_at' => 'datetime',
    ];

    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null;
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function contestant(): BelongsTo
    {
        return $this->belongsTo(Contestant::class);
    }

    public function eventCategory(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class);
    }

    public function contestantClass(): BelongsTo
    {
        return $this->belongsTo(ContestantClass::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function ranking(): HasOne
    {
        return $this->hasOne(Ranking::class);
    }
}
