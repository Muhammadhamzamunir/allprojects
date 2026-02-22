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
        Schema::create('inventory_transfers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid');
            $table->string('status')->default('draft');
            $table->string('reference_number')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->dateTime('ordered_date')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('shipping_via')->nullable();
            $table->text('notes')->nullable();
            $table->foreignUuid('sending_shop')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('receiving_shop')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('created_by')->nullable()->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->nullable()->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('inventory_transfers');
    }
};
