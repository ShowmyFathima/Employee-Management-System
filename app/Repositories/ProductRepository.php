<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Unit;
use App\Models\Category;
use App\Models\Tax;
use App\Models\BusinessLocation;
use App\Models\InventoryTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAllPaginated(int  = 15, ?string  = null): LengthAwarePaginator
    {
         = Product::with(['unit', 'category', 'tax', 'businessLocations'])
            ->latest('id');

        if () {
            ->where(function () use () {
                ->where('product_name', 'like', "%{}%")
                  ->orWhere('sku', 'like', "%{}%");
            });
        }

        return ->paginate();
    }

    public function findById(int ): Product
    {
        return Product::with(['unit', 'category', 'tax', 'businessLocations', 'inventoryTransactions'])
            ->findOrFail();
    }

    public function findBySku(string ): ?Product
    {
        return Product::where('sku', )->first();
    }

    public function create(array ): Product
    {
        return Product::create();
    }

    public function update(int , array ): Product
    {
         = ->findById();
        ->update();
        return ;
    }

    public function delete(int ): bool
    {
         = ->findById();
        return ->delete();
    }

    public function syncBusinessLocations(Product , array ): void
    {
        ->businessLocations()->sync();
    }

    public function getUnits(): Collection
    {
        return Unit::orderBy('name')->get();
    }

    public function getCategories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function getTaxes(): Collection
    {
        return Tax::orderBy('name')->get();
    }

    public function getBusinessLocations(): Collection
    {
        return BusinessLocation::where('is_active', true)->orderBy('name')->get();
    }

    public function createInventoryTransaction(array ): InventoryTransaction
    {
        return InventoryTransaction::create();
    }
}
