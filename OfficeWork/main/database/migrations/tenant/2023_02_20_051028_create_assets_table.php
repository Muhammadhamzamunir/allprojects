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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->text('directories')->nullable();
            $table->string('serial_number')->nullable();
            $table->foreignId('registry_id')->nullable()->references('id')->on('registries')->nullOnDelete();
            $table->foreignUuid('customer_id')->nullable()->references('id')->on('customers')->nullOnDelete();
            $table->foreignUuid('business_branch_id')->nullable()->references('id')->on('business_branches')->nullOnDelete();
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
        Schema::dropIfExists('assets');
    }
};
