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
        Schema::table('base_salaries', function (Blueprint $table) {
            $table->dropColumn(['starting_date']);
            $table->string('calculation_day')->nullable()->after('salary_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('base_salaries', function (Blueprint $table) {
            $table->dateTime('starting_date');
            $table->dropColumn(['calculation_day']);
        });
    }
};
