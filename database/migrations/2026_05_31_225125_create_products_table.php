<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');
            $table->string('name_id');
            $table->string('slug')->unique();
            $table->text('description_en')->nullable();
            $table->text('description_id')->nullable();
            $table->string('category'); // cabinet, door
            $table->decimal('base_price', 12, 2)->default(0);
            $table->json('material_prices')->nullable();
            $table->json('finishing_prices')->nullable();
            $table->decimal('labor_cost', 10, 2)->default(0);
            $table->json('images')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
