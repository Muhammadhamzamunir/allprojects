<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid')->index();
            $table->string('barcode_number')->unique()->nullable()->index();
            $table->string('order_type')->nullable()->default('other');
            $table->timestamp('schedule_date')->nullable()->index();
            $table->timestamp('due_date')->nullable();
            $table->string('location')->nullable();
            $table->string('duration')->nullable();
            $table->string('note')->nullable();
            $table->string('priority')->default('normal');
            $table->foreignId('status_id')->nullable()->references('id')->on('statuses')->nullOnDelete();
            $table->json('checklist')->nullable();
            $table->json('tasks')->nullable();
            $table->string('timer')->default('00:00:00');
            $table->string('timer_status')->default('idle');
            $table->timestamp('leave_time')->nullable();
            $table->foreignUuid('fault_item_id')->nullable()->references('id')->on('fault_items')->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->references('id')->on('leads')->nullOnDelete();
            $table->foreignUuid('customer_id')->nullable()->references('id')->on('customers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('employee_id')->nullable()->references('id')->on('users')->nullOnDelete();
            $table->foreignUuid('delivery_id')->nullable()->references('id')->on('deliveries')->nullOnDelete();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->softDeletes();
            $table->timestamps();

            $table->index('created_at');
            $table->index('status_id');
            $table->index('fault_item_id');
            $table->index('lead_id');
            $table->index('customer_id');
            $table->index('employee_id');
            $table->index('business_branch_id');

            // Adding indexes to the fault_items table
            DB::statement('ALTER TABLE fault_items ADD INDEX fault_items_task_type_index (task_type(191))');
            DB::statement('ALTER TABLE fault_items ADD INDEX fault_items_note_index (note(191))');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        // Dropping indexes from the fault_items table
        DB::statement('ALTER TABLE fault_items DROP INDEX fault_items_task_type_index');
        DB::statement('ALTER TABLE fault_items DROP INDEX fault_items_note_index');

        Schema::dropIfExists('work_orders');
    }
};
