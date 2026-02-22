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
        Schema::table('business_settings', function (Blueprint $table) {
            // Add unified work order completion status
            $table->foreignId('work_order_completion_status_id')->nullable()->after('work_order_location_status_id')->constrained('statuses')->nullOnDelete();
            
            // Add JSON column for enabled actions
            $table->json('work_order_completion_actions')->nullable()->after('work_order_completion_status_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_settings', function (Blueprint $table) {
            $table->dropForeign(['work_order_completion_status_id']);
            $table->dropColumn(['work_order_completion_status_id', 'work_order_completion_actions']);
        });
    }
};
