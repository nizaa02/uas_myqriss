<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Payment;
use Illuminate\Support\Str;
class BusinessQris extends Model
{
    protected $table = 'business_qris';

    protected $fillable = [
        'business_id',
        'qris_name',
        'qris_image',
        'provider',
        'merchant_id',
        'is_active',
        'public_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($qris) {
            if (empty($qris->public_token)) {
                $qris->public_token = (string) Str::uuid();
            }
        });
    }
}
