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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->index();
            $table->string('source')->nullable()->index();
            $table->text('lead_comment')->nullable();
            $table->foreignId('status_id')->nullable()->references('id')->on('statuses')->cascadeOnDelete()->nullOnDelete();
            $table->foreignUuid('business_branch_id')->nullable()->references('id')->on('business_branches')->nullOnDelete();
            $table->foreignUuid('customer_id')->references('id')->on('customers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('employee_id')->nullable()->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status_id');
            $table->index('customer_id');
            $table->index('employee_id');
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
        Schema::dropIfExists('leads');
    }
};
