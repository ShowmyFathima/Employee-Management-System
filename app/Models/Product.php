<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected  = [
        'product_name',
        'sku',
        'unit_id',
        'category_id',
        'manage_stock',
        'alert_quantity',
        'image_path',
        'description_enabled',
        'description',
        'imei_or_serial_enabled',
        'imei_or_serial_number',
        'not_for_selling',
        'secondary_unit_id',
        'packaging_quantity',
        'applicable_tax_id',
        'selling_price_tax_type',
        'cost_price',
        'retail_price',
        'max_retail_price',
        'tax_percent',
        'tax_amount',
        'final_price',
    ];

    protected  = [
        'manage_stock' => 'boolean',
        'description_enabled' => 'boolean',
        'imei_or_serial_enabled' => 'boolean',
        'not_for_selling' => 'boolean',
        'alert_quantity' => 'decimal:2',
        'packaging_quantity' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'retail_price' => 'decimal:2',
        'max_retail_price' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'final_price' => 'decimal:2',
    ];

    public function unit(): BelongsTo
    {
        return ->belongsTo(Unit::class, 'unit_id');
    }

    public function secondaryUnit(): BelongsTo
    {
        return ->belongsTo(Unit::class, 'secondary_unit_id');
    }

    public function category(): BelongsTo
    {
        return ->belongsTo(Category::class, 'category_id');
    }

    public function tax(): BelongsTo
    {
        return ->belongsTo(Tax::class, 'applicable_tax_id');
    }

    public function businessLocations(): BelongsToMany
    {
        return ->belongsToMany(BusinessLocation::class, 'product_business_location');
    }

    public function inventoryTransactions(): HasMany
    {
        return ->hasMany(InventoryTransaction::class, 'product_id');
    }
}
