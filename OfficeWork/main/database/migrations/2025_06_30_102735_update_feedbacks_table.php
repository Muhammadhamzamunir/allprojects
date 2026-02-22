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
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropColumn('image');
            $table->foreignId('parent_id')->nullable()->constrained('feedbacks')->onDelete('cascade');
            $table->string('title')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->string('image')->nullable();
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
            $table->string('title')->nullable(false)->change();
        });
    }
};
