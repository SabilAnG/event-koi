<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContestantPhoto extends Model
{
    use HasFactory;

    protected $fillable = ['contestant_id', 'path', 'caption', 'is_primary', 'sort_order'];

    protected $casts = ['is_primary' => 'bool'];

    public function contestant(): BelongsTo
    {
        return $this->belongsTo(Contestant::class);
    }
}
