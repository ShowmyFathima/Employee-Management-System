<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessLocation extends Model
{
    use HasFactory;

    protected  = [
        'name',
        'code',
        'is_active',
    ];

    protected  = [
        'is_active' => 'boolean',
    ];

    public function products(): BelongsToMany
    {
        return ->belongsToMany(Product::class, 'product_business_location');
    }

    public function inventoryTransactions(): HasMany
    {
        return ->hasMany(InventoryTransaction::class, 'business_location_id');
    }
}
