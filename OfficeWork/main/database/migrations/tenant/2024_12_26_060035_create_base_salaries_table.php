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
        Schema::create('base_salaries', function (Blueprint $table) {
            $table->uuid('id')->primary()->index();
            $table->string('salary_type');
            $table->dateTime('starting_date');
            $table->unsignedFloat('base_salary')->default(0.0);
            $table->boolean('allowed_overtime')->default(false);
            $table->unsignedFloat('overtime_hourly_rate')->default(0.0);
            $table->text('description')->nullable();
            $table->foreignUuid('employee_id')->nullable()->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->index('employee_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('base_salaries');
    }
};
