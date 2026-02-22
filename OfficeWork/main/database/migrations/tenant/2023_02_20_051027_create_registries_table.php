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
        Schema::create('registries', function (Blueprint $table) {
            $table->id();
            $table->string('registry_type')->default('asset');
            $table->string('name');
            $table->text('image')->nullable();
            $table->string('type');
            $table->foreignId('parent_id')->nullable()->references('id')->on('registries')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'registry_type'], 'type_registry_type_index');
            $table->index('parent_id', 'parent_id_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('registries', function (Blueprint $table) {
            $table->dropIndex('type_registry_type_index');
            $table->dropForeign(['parent_id']);
        });

        Schema::dropIfExists('registries');
    }
};
