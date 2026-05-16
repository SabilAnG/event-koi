<?php

namespace App\Models;

use App\Traits\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class League extends Model
{
    use BelongsToOrganization, HasFactory, SoftDeletes;

    protected $fillable = ['organization_id', 'name', 'slug', 'scope', 'description', 'is_active'];

    protected $casts = ['is_active' => 'bool'];

    public function seasons(): HasMany
    {
        return $this->hasMany(LeagueSeason::class);
    }
}
