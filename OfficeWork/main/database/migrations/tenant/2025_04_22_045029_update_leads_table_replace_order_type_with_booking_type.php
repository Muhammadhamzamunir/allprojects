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
        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'order_type_id')) {
                $table->dropForeign(['order_type_id']);
                $table->dropColumn('order_type_id');
            }

            $table->string('booking_type')->nullable()->after('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('booking_type');
            $table->foreignId('order_type_id')->nullable()->after('location')->constrained('order_types')->nullOnDelete();
        });
    }
};
