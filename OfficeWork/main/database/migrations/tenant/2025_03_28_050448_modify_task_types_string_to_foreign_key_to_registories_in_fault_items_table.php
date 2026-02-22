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
            $table->dropColumn('task_type');
            $table->foreignId('task_type_id')->nullable()->references('id')->on('registries')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fault_items', function (Blueprint $table) {
            $table->dropForeign('fault_items_task_type_id_foreign');
            $table->dropColumn('task_type');
            $table->text('task_type');
        });
    }
};
