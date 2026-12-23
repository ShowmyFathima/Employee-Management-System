<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_business_location', function (Blueprint ) {
            ->id();
            ->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            ->foreignId('business_location_id')->constrained('business_locations')->cascadeOnDelete();
            ->timestamps();

            ->unique(['product_id', 'business_location_id'], 'prod_loc_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_business_location');
    }
};
