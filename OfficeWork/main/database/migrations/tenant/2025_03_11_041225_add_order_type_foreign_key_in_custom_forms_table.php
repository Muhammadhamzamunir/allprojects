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
        Schema::table('custom_forms', function (Blueprint $table) {
            $table->dropColumn('custom_form_type');
            $table->foreignId('order_type_id')->nullable()->references('id')->on('order_types')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_forms', function (Blueprint $table) {
            $table->string('custom_form_type');
            $table->dropForeign('custom_forms_order_type_id_foreign');
            $table->dropColumn('order_type_id');
        });
    }
};
