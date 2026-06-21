<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            // morph to User (B2C) or School (B2B)
            $table->string('subscribable_type', 80);
            $table->unsignedBigInteger('subscribable_id');
            $table->string('plan', 30);                 // free, starter, pro, enterprise, individual_basic, individual_premium
            $table->string('status', 20)->default('trialing'); // trialing, active, past_due, cancelled, expired
            $table->timestamp('trial_ends_at')->nullable();
            $table->date('current_period_start')->nullable();
            $table->date('current_period_end')->nullable();
            $table->foreignId('source_payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['subscribable_type', 'subscribable_id'], 'subscribable_idx');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
