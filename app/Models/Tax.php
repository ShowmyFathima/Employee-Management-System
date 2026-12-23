<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tax extends Model
{
    use HasFactory;

    protected  = [
        'name',
        'rate',
    ];

    protected  = [
        'rate' => 'decimal:2',
    ];

    public function products(): HasMany
    {
        return ->hasMany(Product::class, 'applicable_tax_id');
    }
}
