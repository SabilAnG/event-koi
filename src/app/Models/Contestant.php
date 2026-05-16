<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contestant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'name', 'breed', 'variety', 'bloodline',
        'gender', 'size_cm', 'birth_date', 'photo',
        'description', 'owner_certificate', 'meta',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'size_cm'    => 'integer',
        'meta'       => 'array',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ContestantPhoto::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ContestantDocument::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ContestantHistory::class);
    }

    public function registrationItems(): HasMany
    {
        return $this->hasMany(RegistrationItem::class);
    }

    /**
     * Locked dari edit field kompetisi (size/breed/variety/bloodline)
     * kalau koi sudah terdaftar di registration apapun yang belum dibatalkan.
     */
    public function isLockedForCompetition(): bool
    {
        return $this->registrationItems()
            ->whereHas('registration', fn ($q) => $q->whereNotIn('status', ['cancelled', 'rejected', 'expired']))
            ->exists();
    }

    /** Field kompetisi yang TIDAK boleh diubah saat koi locked */
    public static function competitionFields(): array
    {
        return ['size_cm', 'breed', 'variety', 'bloodline', 'gender', 'birth_date'];
    }
}
