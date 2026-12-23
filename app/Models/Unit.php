<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    use HasFactory;

    protected  = [
        'name',
        'short_name',
    ];

    public function products(): HasMany
    {
        return ->hasMany(Product::class, 'unit_id');
    }
}
