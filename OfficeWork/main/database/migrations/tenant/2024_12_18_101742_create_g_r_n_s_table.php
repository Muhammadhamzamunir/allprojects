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
        Schema::create('g_r_n_s', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid');
            $table->string('name');
            $table->string('status')->default('draft');
            $table->integer('received_qty')->nullable();
            $table->foreignUuid('received_by')->nullable()->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('received_date')->nullable();
            $table->text('note')->nullable();
            $table->unsignedFloat('subtotal')->default(0);
            $table->unsignedFloat('shipping')->default(0);
            $table->unsignedFloat('other')->default(0);
            $table->unsignedFloat('total')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_r_n_s');
    }
};
