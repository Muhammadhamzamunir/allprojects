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
        Schema::table('leads', function (Blueprint $table) {
            $table->string('type')->nullable()->after('status_id');
            $table->timestamp('schedule_date')->nullable()->index()->after('type');
            $table->string('duration')->nullable()->after('schedule_date');
            $table->text('note')->nullable()->after('duration');
            $table->text('location')->nullable()->after('note');;
            $table->foreignId('order_type_id')->nullable()->references('id')->on('order_types')->nullOnDelete();
            $table->foreignUuid('fault_item_id')->nullable()->references('id')->on('fault_items')->nullOnDelete();

            $table->index('fault_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign(['fault_item_id']);
            $table->dropForeign(['order_type_id']);


            $table->dropIndex(['schedule_date']);
            $table->dropIndex(['fault_item_id']);

            $table->dropColumn([
                'type',
                'schedule_date',
                'duration',
                'note',
                'location',
                'order_type_id',
                'fault_item_id'
            ]);
        });
    }
};
