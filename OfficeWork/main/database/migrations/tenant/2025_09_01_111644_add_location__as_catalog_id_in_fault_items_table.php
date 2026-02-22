<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fault_items', function (Blueprint $table) {
            $table->dropForeign(['asset_location_id']);
            $table->dropColumn('asset_location_id');

            $table->foreignId('catalog_id')->nullable()->references('id')->on('registries')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fault_items', function (Blueprint $table) {
            $table->dropForeign(['catalog_id']);
            $table->dropColumn('catalog_id');

            $table->foreignId('asset_location_id')->nullable()->references('id')->on('asset_locations')->nullOnDelete();
        });
    }
};
