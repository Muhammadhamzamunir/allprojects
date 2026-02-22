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
            $table->timestamp('schedule_date')->nullable()->index();
            $table->foreignUuid('employee_id')->nullable()->references('id')->on('users')->nullOnDelete();
            $table->foreignId('status_id')->nullable()->references('id')->on('statuses')->nullOnDelete();
            $table->foreignUuid('work_order_id')->nullable()->references('id')->on('work_orders')->cascadeOnDelete()->nullOnDelete();
            $table->json('checklist')->nullable();
            $table->string('duration')->nullable();
            $table->json('tasks')->nullable();
            $table->integer('timer')->default(0);
            $table->string('timer_status')->default('stop');
            $table->timestamp('leave_time')->nullable();

            $table->dropColumn([
                'attributes',
                'note',
                'initial_estimate',
                'pre_payment_amount',
                'is_pre_payment_paid',
            ]);

        });

        Schema::dropIfExists('asset_locations');
        Schema::dropIfExists('fault_item_issues');
        Schema::dropIfExists('fault_item_accessories');


        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['registry_id']);

            $table->dropColumn([
                'directories',
                'customer_id',
                'registry_id',
            ]);
        });

//        Schema::table('work_orders', function (Blueprint $table) {
//            $table->dropForeign(['employee_id']);
//            $table->dropForeign(['customer_id']);
//
//            $table->dropColumn([
//               'schedule_date',
//               'location',
//               'duration',
//               'note',
//               'evaluation_note',
//               'customer_id',
//               'checklist',
//               'tasks',
//               'timer',
//               'timer_status',
//               'leave_time',
//               'employee_id',
//            ]);
//        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
