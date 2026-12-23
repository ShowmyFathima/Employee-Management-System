<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryTransaction extends Model
{
    use HasFactory;

    protected  = [
        'product_id',
        'business_location_id',
        'quantity',
        'transaction_type',
        'reference',
        'transaction_date',
        'user_id',
    ];

    protected  = [
        'quantity' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return ->belongsTo(Product::class, 'product_id');
    }

    public function businessLocation(): BelongsTo
    {
        return ->belongsTo(BusinessLocation::class, 'business_location_id');
    }

    public function user(): BelongsTo
    {
        return ->belongsTo(User::class, 'user_id');
    }
}
