<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();              // e.g. 'material.teak.price'
            $table->text('value')->nullable();            // stored as string, cast on read
            $table->string('type')->default('string');    // string | number | boolean | json
            $table->string('group')->index();             // material | finishing | labor | configurator
            $table->string('label');                      // human-readable name
            $table->string('unit')->nullable();           // e.g. 'Rp/m²', 'Rp/unit'
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
