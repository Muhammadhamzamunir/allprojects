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
        Schema::create('balances', function (Blueprint $table) {
            $table->id();
            $table->uuid('balanceable_id')->nullable();
            $table->string('balanceable_type')->nullable();
            $table->float('amount')->default(0.0);
            $table->uuid('referenceable_id')->nullable();
            $table->string('referenceable_type')->nullable();
            $table->boolean('paid')->default(false)->index();
            $table->timestamps();

            $table->index(['balanceable_id', 'balanceable_type'], 'balanceable_index');
            $table->index(['referenceable_id', 'referenceable_type'], 'referenceable_index');

            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('balances');
    }
};
