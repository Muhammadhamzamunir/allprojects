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
            $table->dropIndex('customers_uid_index');
            $table->dropColumn('uid');
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('uid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('uid')->index();
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->string('uid');
        });
    }
};
