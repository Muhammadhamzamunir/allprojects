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
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['customer_business_id']);
            $table->dropColumn('customer_business_id');
        });
        Schema::dropIfExists('customer_businesses');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('customer_businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->decimal('balance', 15, 0)->nullable();
            $table->timestamps();
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('customer_business_id')->nullable()->after('password')->references('id')->on('customer_businesses')->nullOnDelete();
        });
    }
};
