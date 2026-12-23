<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_transactions', function (Blueprint ) {
            ->id();
            ->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            ->foreignId('business_location_id')->constrained('business_locations')->cascadeOnDelete();
            ->decimal('quantity', 12, 2)->default(0.00);
            ->string('transaction_type')->default('opening_stock');
            ->string('reference')->nullable();
            ->date('transaction_date');
            ->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            ->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
