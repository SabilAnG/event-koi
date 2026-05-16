<?php

namespace App\Models;

use App\Traits\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Judge extends Model
{
    use BelongsToOrganization, HasFactory, SoftDeletes;

    protected $fillable = ['organization_id', 'user_id', 'specialization', 'license_number', 'status', 'meta'];

    protected $casts = ['meta' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(JudgeAssignment::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
