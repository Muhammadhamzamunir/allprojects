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
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('due_date')->nullable()->index();
            $table->foreignUuid('work_order_id')->nullable()->references('id')->on('work_orders')->cascadeOnDelete()->nullOnDelete();
            $table->foreignUuid('assigned_by')->nullable()->references('id')->on('users')->cascadeOnDelete()->nullOnDelete();
            $table->foreignUuid('assigned_to')->nullable()->references('id')->on('users')->cascadeOnDelete()->nullOnDelete();
            $table->boolean('completed')->default(false)->index();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('created_at');
            $table->index('work_order_id');
            $table->index('assigned_by');
            $table->index('assigned_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
