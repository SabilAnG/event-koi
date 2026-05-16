<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationStatusLog extends Model
{
    use HasFactory;

    protected $fillable = ['registration_id', 'user_id', 'from_status', 'to_status', 'note'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
