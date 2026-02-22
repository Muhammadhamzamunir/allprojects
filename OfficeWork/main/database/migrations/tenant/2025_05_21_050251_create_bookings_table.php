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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->index();
            $table->timestamp('schedule_date')->nullable()->index();
            $table->string('booking_type')->nullable();
            $table->string('duration')->nullable();
            $table->string('note')->nullable();
            $table->foreignUuid('fault_item_id')->nullable()->references('id')->on('fault_items')->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->references('id')->on('leads')->nullOnDelete();
            $table->foreignUuid('employee_id')->nullable()->references('id')->on('users')->nullOnDelete();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('fault_item_id');
            $table->index('lead_id');
            $table->index('employee_id');
            $table->index('business_branch_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
