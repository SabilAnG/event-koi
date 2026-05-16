<?php

namespace App\Models;

use App\Traits\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venue extends Model
{
    use BelongsToOrganization, HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id', 'name', 'slug', 'city', 'province', 'country',
        'address', 'latitude', 'longitude', 'capacity', 'meta',
    ];

    protected $casts = [
        'meta'      => 'array',
        'latitude'  => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
