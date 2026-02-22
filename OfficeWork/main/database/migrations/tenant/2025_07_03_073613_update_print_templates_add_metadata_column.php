<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('print_templates', function (Blueprint $table) {
            $table->dropColumn([
                'entity_type',
                'printer_type',
                'size',
                'width',
                'width_unit',
                'height',
                'height_unit',
            ]);

            $table->json('metadata')->nullable()->after('name');
            $table->string('type')->after('metadata');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('print_templates', function (Blueprint $table) {
            $table->string('entity_type')->nullable();
            $table->string('printer_type')->nullable();
            $table->string('size')->nullable();
            $table->float('width')->default(0.0);
            $table->string('width_unit')->nullable();
            $table->float('height')->default(0.0);
            $table->string('height_unit')->nullable();
            $table->dropColumn('metadata');
            $table->dropColumn('type');
        });
    }
};
