<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContestantDocument extends Model
{
    use HasFactory;

    protected $fillable = ['contestant_id', 'type', 'path', 'label'];

    public function contestant(): BelongsTo
    {
        return $this->belongsTo(Contestant::class);
    }
}
