<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('number', 40)->unique();         // BDH-INV-2026-0001
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('plan_key', 50);
            $table->string('plan_name', 100);
            $table->string('cycle', 12)->default('monthly');  // monthly | yearly | one-time
            $table->unsignedBigInteger('amount_paise');       // base
            $table->unsignedSmallInteger('tax_rate_bps')->default(0); // GST etc in basis-points (1800 = 18.00 %)
            $table->unsignedBigInteger('tax_paise')->default(0);
            $table->unsignedBigInteger('total_paise');
            $table->char('currency', 3)->default('INR');
            $table->string('status', 20)->default('pending'); // pending | paid | cancelled | refunded
            $table->timestamp('issued_at');
            $table->timestamp('paid_at')->nullable();
            $table->string('pdf_path', 255)->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->string('billing_name', 160)->nullable();
            $table->string('billing_email', 160)->nullable();
            $table->text('billing_address')->nullable();
            $table->string('billing_gstin', 40)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['status', 'issued_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
