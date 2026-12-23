<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint ) {
            ->id();
            ->string('product_name');
            ->string('sku')->unique();
            ->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            ->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            ->boolean('manage_stock')->default(true);
            ->decimal('alert_quantity', 10, 2)->default(0.00);
            ->string('image_path')->nullable();

            // Additional details
            ->boolean('description_enabled')->default(false);
            ->text('description')->nullable();
            ->boolean('imei_or_serial_enabled')->default(false);
            ->string('imei_or_serial_number')->nullable();
            ->boolean('not_for_selling')->default(false);

            // Optional packaging
            ->foreignId('secondary_unit_id')->nullable()->constrained('units')->nullOnDelete();
            ->decimal('packaging_quantity', 10, 2)->nullable();

            // Pricing & Tax
            ->foreignId('applicable_tax_id')->nullable()->constrained('taxes')->nullOnDelete();
            ->enum('selling_price_tax_type', ['exclusive', 'inclusive'])->default('exclusive');
            ->decimal('cost_price', 12, 2)->default(0.00);
            ->decimal('retail_price', 12, 2)->default(0.00);
            ->decimal('max_retail_price', 12, 2)->nullable();
            ->decimal('tax_percent', 5, 2)->default(0.00);
            ->decimal('tax_amount', 12, 2)->default(0.00);
            ->decimal('final_price', 12, 2)->default(0.00);

            ->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
