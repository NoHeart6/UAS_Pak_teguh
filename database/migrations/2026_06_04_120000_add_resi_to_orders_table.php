<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Resi / waybill / tracking code — auto-generated, can be overridden by admin
            $table->string('resi', 32)->nullable()->unique()->after('order_number');
            $table->index('resi');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['resi']);
            $table->dropIndex(['resi']);
            $table->dropColumn('resi');
        });
    }
};
