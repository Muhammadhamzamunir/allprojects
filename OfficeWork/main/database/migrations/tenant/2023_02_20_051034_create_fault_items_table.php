<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fault_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('asset_id')->nullable()->references('id')->on('assets')->nullOnDelete();
            $table->string('type')->default('asset');
            $table->text('task_type');
            $table->text('directories')->nullable();
            $table->unsignedFloat('initial_estimate')->default(0.0);
            $table->text('note')->nullable();
            $table->text('attributes')->nullable();
            $table->unsignedFloat('pre_payment_amount')->default(0.0);
            $table->boolean('is_pre_payment_paid')->default(false);
            $table->foreignId('asset_location_id')->nullable()->references('id')->on('asset_locations')->nullOnDelete();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fault_items');
    }
};
