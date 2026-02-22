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
        Schema::create('notable', function (Blueprint $table) {
            $table->id();
            $table->string('notable_type');
            $table->foreignId('note_id')->references('id')->on('notes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->uuid('notable_id');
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
        Schema::dropIfExists('notable');
    }
};
