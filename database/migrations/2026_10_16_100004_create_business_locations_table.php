<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_locations', function (Blueprint ) {
            ->id();
            ->string('name');
            ->string('code')->nullable();
            ->boolean('is_active')->default(true);
            ->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_locations');
    }
};
