<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id', 'payment_method_id', 'bank_account_id',
        'reference', 'provider_transaction_id',
        'amount', 'currency', 'status',
        'paid_at', 'payload',
        'proof_path', 'sender_name', 'sender_bank', 'sender_account',
        'transferred_at', 'user_notes', 'admin_notes',
        'verified_by', 'verified_at', 'rejection_reason',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'paid_at'        => 'datetime',
        'transferred_at' => 'datetime',
        'verified_at'    => 'datetime',
        'status'         => PaymentStatus::class,
        'payload'        => 'array',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function method(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PaymentLog::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'verified_by');
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->proof_path ? \Illuminate\Support\Facades\Storage::url($this->proof_path) : null;
    }
}
