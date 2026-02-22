<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\AfterSalesActionEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('after_sales_actions', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->unsignedInteger('quantity')->default(0);
            $table->text('reason')->nullable();
            $table->text('other_reason')->nullable();
            $table->text('inventory_serial_numbers')->nullable();
            $table->foreignUuid('quote_item_id')->nullable()->references('id')->on('quote_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('sale_id')->nullable()->references('id')->on('sales')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('after_sales_actions');
    }
};
