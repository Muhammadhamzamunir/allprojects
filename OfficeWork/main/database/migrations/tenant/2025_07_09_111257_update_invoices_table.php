<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->dropColumn([
                'type',
                'status',
                'net_payment',
                'note',
                'balance_amount',
                'due_date',
                'sent_at',
                'paid_at',
            ]);

            $table->string('payment_link')->nullable()->after('invoice_amount');
            $table->foreignId('status_id')->nullable()->after('payment_link')
                ->constrained('statuses')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropColumn(['status_id', 'payment_link']);

            $table->string('type')->nullable();
            $table->string('status')->default('draft');
            $table->string('net_payment')->nullable();
            $table->text('note')->nullable();
            $table->unsignedFloat('balance_amount')->default(0.0);
            $table->dateTime('due_date')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();
        });
    }
};
