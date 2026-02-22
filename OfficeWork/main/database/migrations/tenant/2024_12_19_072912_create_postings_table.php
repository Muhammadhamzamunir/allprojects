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
        Schema::create('postings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid');
            $table->foreignUuid('vendor_id')->nullable()->references('id')->on('vendors')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('grn_id')->nullable()->references('id')->on('g_r_n_s')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('reference_no')->nullable();
            $table->timestamp('date')->nullable();
            $table->text('note')->nullable();
            $table->unsignedFloat('subtotal')->default(0);
            $table->unsignedFloat('shipping')->default(0);
            $table->unsignedFloat('other')->default(0);
            $table->unsignedFloat('total')->default(0);
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postings');
    }
};
