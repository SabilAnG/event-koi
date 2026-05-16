<?php

namespace App\Models;

use App\Enums\EventStatus;
use App\Traits\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Event extends Model
{
    use BelongsToOrganization, HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'organization_id', 'venue_id', 'created_by',
        'title', 'slug', 'description',
        'banner', 'thumbnail', 'status',
        'start_date', 'end_date',
        'registration_open', 'registration_close',
        'max_contestants', 'entry_fee', 'is_featured',
        'rules', 'meta',
    ];

    protected $casts = [
        'start_date'         => 'datetime',
        'end_date'           => 'datetime',
        'registration_open'  => 'datetime',
        'registration_close' => 'datetime',
        'is_featured'        => 'bool',
        'status'             => EventStatus::class,
        'rules'              => 'array',
        'meta'               => 'array',
        'entry_fee'          => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'status', 'start_date', 'end_date'])
            ->logOnlyDirty();
    }

    protected static function booted(): void
    {
        $invalidate = function (Event $event) {
            Cache::forget("event:slug:{$event->slug}");
            for ($n = 1; $n <= 20; $n++) {
                Cache::forget("events:upcoming:{$n}");
            }
        };
        static::saved($invalidate);
        static::deleted($invalidate);
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(EventCategory::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(EventSchedule::class);
    }

    public function ruleItems(): HasMany
    {
        return $this->hasMany(EventRule::class);
    }

    public function sponsors(): HasMany
    {
        return $this->hasMany(EventSponsor::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function judgeAssignments(): HasMany
    {
        return $this->hasMany(JudgeAssignment::class);
    }

    public function rankings(): HasMany
    {
        return $this->hasMany(Ranking::class);
    }

    public function isRegistrationOpen(): bool
    {
        $now = now();
        return $this->registration_open?->lte($now) && $this->registration_close?->gte($now);
    }
}
