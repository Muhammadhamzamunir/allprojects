<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->date('joining_date');
            $table->string('pin')->nullable();
            $table->string('image')->nullable();
            $table->string('time_zone')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->boolean('is_active')->default(false);
            $table->foreignUuid('selected_branch_id')->nullable()->references('id')->on('business_branches')->nullOnDelete();
            $table->foreignUuid('selected_register_id')->nullable()->references('id')->on('transaction_registers')->nullOnDelete();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
