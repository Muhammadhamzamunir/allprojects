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
        Schema::dropIfExists('asset_locations');
        Schema::table('fault_items', function (Blueprint $table) {
            $table->foreignId('registry_id')->nullable()->references('id')->on('registries')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fault_items', function (Blueprint $table) {
            $table->dropForeign(['registry_id']);
            $table->dropColumn('registry_id');
        });
    }
};
