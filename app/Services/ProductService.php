<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Tax;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface 
    ) {}

    public function getFormData(): array
    {
        return [
            'units' => ->productRepository->getUnits(),
            'categories' => ->productRepository->getCategories(),
            'taxes' => ->productRepository->getTaxes(),
            'businessLocations' => ->productRepository->getBusinessLocations(),
        ];
    }

    public function getAllProducts(int  = 15, ?string  = null)
    {
        return ->productRepository->getAllPaginated(, );
    }

    public function getProductById(int ): Product
    {
        return ->productRepository->findById();
    }

    public function generateSku(): string
    {
        do {
             = 'SKU-' . strtoupper(Str::random(8));
        } while (->productRepository->findBySku());

        return ;
    }

    public function calculateTaxAndFinalPrice(float , ?float , string ): array
    {
         = ( !== null &&  > 0) ? (float) : 0.0;
         = max(0.0, (float));

        if ( <= 0) {
            return [
                'tax_percent' => 0.00,
                'tax_amount' => 0.00,
                'final_price' => round(, 2),
                'base_price' => round(, 2),
            ];
        }

        if (strtolower() === 'inclusive') {
            // Formula for inclusive tax:
            // Tax Amount = Inclusive Price * Tax Rate / (100 + Tax Rate)
            // Base Price = Inclusive Price / (1 + Tax Rate / 100)
             = ( * ) / (100 + );
             =  / (1 + ( / 100));

            return [
                'tax_percent' => round(, 2),
                'tax_amount' => round(, 2),
                'final_price' => round(, 2),
                'base_price' => round(, 2),
            ];
        }

        // Exclusive tax formula:
        // Tax Amount = Base Price * Tax Rate / 100
        // Final Price = Base Price + Tax Amount
         = ( * ) / 100;
         =  + ;

        return [
            'tax_percent' => round(, 2),
            'tax_amount' => round(, 2),
            'final_price' => round(, 2),
            'base_price' => round(, 2),
        ];
    }

    public function createProduct(array , ?UploadedFile  = null, string  = 'save'): Product
    {
         = null;

        try {
            if () {
                 = ->store('products', 'public');
            }

            return DB::transaction(function () use (, , ) {
                 = !empty(['sku']) ? trim(['sku']) : ->generateSku();

                 = 0.0;
                if (!empty(['applicable_tax_id'])) {
                     = Tax::find(['applicable_tax_id']);
                    if () {
                         = (float)->rate;
                    }
                }

                 = ['selling_price_tax_type'] ?? 'exclusive';
                 = (float)(['retail_price'] ?? 0.0);
                 = (float)(['cost_price'] ?? 0.0);
                 = !empty(['max_retail_price']) ? (float)['max_retail_price'] : null;

                 = ->calculateTaxAndFinalPrice(, , );

                 = isset(['manage_stock']) ? (bool)['manage_stock'] : true;
                 =  ? (float)(['alert_quantity'] ?? 0.0) : 0.0;

                 = ->productRepository->create([
                    'product_name' => ['product_name'],
                    'sku' => ,
                    'unit_id' => ['unit_id'],
                    'category_id' => ['category_id'],
                    'manage_stock' => ,
                    'alert_quantity' => ,
                    'image_path' => ,
                    'description_enabled' => !empty(['description_enabled']),
                    'description' => !empty(['description_enabled']) ? (['description'] ?? null) : null,
                    'imei_or_serial_enabled' => !empty(['imei_or_serial_enabled']),
                    'imei_or_serial_number' => !empty(['imei_or_serial_enabled']) ? (['imei_or_serial_number'] ?? null) : null,
                    'not_for_selling' => !empty(['not_for_selling']),
                    'secondary_unit_id' => !empty(['secondary_unit_id']) ? ['secondary_unit_id'] : null,
                    'packaging_quantity' => !empty(['packaging_quantity']) ? (float)['packaging_quantity'] : null,
                    'applicable_tax_id' => !empty(['applicable_tax_id']) ? ['applicable_tax_id'] : null,
                    'selling_price_tax_type' => ,
                    'cost_price' => ,
                    'retail_price' => ,
                    'max_retail_price' => ,
                    'tax_percent' => ['tax_percent'],
                    'tax_amount' => ['tax_amount'],
                    'final_price' => ['final_price'],
                ]);

                // Attach business locations
                 = ['business_locations'] ?? [];
                if (!empty()) {
                    ->productRepository->syncBusinessLocations(, );
                }

                // Handle opening stock if requested and stock management enabled
                if ( === 'save_and_opening_stock' && ) {
                     = isset(['opening_stock_quantity']) && ['opening_stock_quantity'] > 0
                        ? (float)['opening_stock_quantity']
                        : ( > 0 ?  : 10.00);

                    foreach ( as ) {
                        ->productRepository->createInventoryTransaction([
                            'product_id' => ->id,
                            'business_location_id' => ,
                            'quantity' => ,
                            'transaction_type' => 'opening_stock',
                            'reference' => 'INIT-STOCK-' . ->sku,
                            'transaction_date' => now()->toDateString(),
                            'user_id' => Auth::id(),
                        ]);
                    }
                }

                return ;
            });
        } catch (Throwable ) {
            if ( && Storage::disk('public')->exists()) {
                Storage::disk('public')->delete();
            }
            throw ;
        }
    }
}
