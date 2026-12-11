<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Capital extends Model
{
    protected $fillable = [
        'business_id',
        'capital_name',
        'amount',
        'capital_date',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'capital_date' => 'date',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}