<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taskables', function (Blueprint $table) {
            $table->uuid('task_id');
            $table->uuid('taskable_id');
            $table->string('taskable_type');

            $table->primary(['task_id', 'taskable_id', 'taskable_type']);

            $table->foreign('task_id')->references('id')->on('tasks')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taskables');
    }
};
