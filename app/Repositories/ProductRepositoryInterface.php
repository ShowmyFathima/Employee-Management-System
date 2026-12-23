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

interface ProductRepositoryInterface
{
    public function getAllPaginated(int  = 15, ?string  = null): LengthAwarePaginator;
    public function findById(int ): Product;
    public function findBySku(string ): ?Product;
    public function create(array ): Product;
    public function update(int , array ): Product;
    public function delete(int ): bool;
    public function syncBusinessLocations(Product , array ): void;
    public function getUnits(): Collection;
    public function getCategories(): Collection;
    public function getTaxes(): Collection;
    public function getBusinessLocations(): Collection;
    public function createInventoryTransaction(array ): InventoryTransaction;
}
