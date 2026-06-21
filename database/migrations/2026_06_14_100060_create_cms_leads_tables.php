<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contact-form submissions captured from the public site (CRM-ready, exportable).
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('email', 200);
            $table->string('phone', 40)->nullable();
            $table->string('subject', 200)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new');      // new | read | replied | archived
            $table->string('source', 60)->nullable();          // which page/form
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 320)->nullable();
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email', 200)->unique();
            $table->string('name', 160)->nullable();
            $table->string('status', 20)->default('subscribed'); // subscribed | unsubscribed | pending
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('contact_messages');
    }
};
