<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;   

class Business extends Model
{
    protected $fillable = [
        'name',
        'category',
        'address',
        'description',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function qris()
    {
        return $this->hasOne(BusinessQris::class);
    }

    public function capitals(): HasMany
    {
        return $this->hasMany(Capital::class);
    }
}
