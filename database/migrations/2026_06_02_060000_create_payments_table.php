<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 20);                  // razorpay | stripe | manual
            $table->string('gateway_payment_id')->nullable()->index();
            $table->string('gateway_order_id')->nullable()->index();
            $table->string('plan', 20);                     // free, starter, pro, enterprise
            $table->unsignedBigInteger('amount_paise');     // amount in paise (INR) or cents (USD)
            $table->char('currency', 3)->default('INR');
            $table->string('status', 20)->default('pending'); // pending|paid|failed|refunded
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
