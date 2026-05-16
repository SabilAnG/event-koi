<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContestantClass extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'size_range', 'breed_filter', 'description', 'sort_order'];

    public function registrationItems(): HasMany
    {
        return $this->hasMany(RegistrationItem::class);
    }
}
