<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'address',
        'status',
        'notes',
    ];

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }
}