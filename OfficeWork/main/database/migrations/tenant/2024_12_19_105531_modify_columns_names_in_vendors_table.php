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
        Schema::table('vendors', function (Blueprint $table) {
            $table->renameColumn('name', 'business_name');
            $table->renameColumn('email', 'business_email');
            $table->renameColumn('phone', 'business_phone');
            $table->renameColumn('representative_first_name', 'first_name');
            $table->renameColumn('representative_last_name', 'last_name');
            $table->renameColumn('representative_phone', 'phone');
            $table->renameColumn('representative_email', 'email');

            $table->dropColumn(['receive_text', 'allow_net_payments']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->renameColumn('first_name', 'representative_first_name');
            $table->renameColumn('last_name', 'representative_last_name');
            $table->renameColumn('phone', 'representative_phone');
            $table->renameColumn('email', 'representative_email');
            $table->renameColumn('business_name', 'name');
            $table->renameColumn('business_email', 'email');
            $table->renameColumn('business_phone', 'phone');

            $table->boolean('receive_text')->default(0);
            $table->boolean('allow_net_payments')->default(0);
        });
    }
};
