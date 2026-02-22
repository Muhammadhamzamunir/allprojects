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
        Schema::create('customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid')->index();
            $table->enum('type', ['individual', 'business'])->index();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('secondary_phone')->nullable();
            $table->string('email')->nullable()->index();
            $table->boolean('receive_texts')->default(0);
            $table->boolean('receive_emails')->default(0);
            $table->string('business_name')->nullable();
            $table->text('address')->nullable();
            $table->text('city')->nullable();
            $table->text('state')->nullable();
            $table->text('country')->nullable();
            $table->string('post_code')->nullable();
            $table->boolean('store_credits')->default(0);
            $table->string('password');
            $table->timestamps();
            $table->softDeletes();

            $table->fullText(['first_name', 'last_name', 'email', 'business_name']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
