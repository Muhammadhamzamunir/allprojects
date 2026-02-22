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
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('registry_id')->nullable()->references('id')->on('registries')->nullOnDelete()->after('id');
            $table->json('other_breadcrumbs')->nullable()->after('registry_id');

            $table->dropForeign(['fault_item_id']);
            $table->dropColumn('fault_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['registry_id']);
            $table->dropColumn(['registry_id', 'other_breadcrumbs']);
            $table->foreignUuid('fault_item_id')->nullable()->references('id')->on('fault_items')->nullOnDelete();
        });
    }
};
