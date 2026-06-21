<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();            // 'individual_basic', 'individual_premium', ...
            $table->string('audience', 20)->default('individual'); // individual | school
            $table->string('name', 100);                    // "Individual Basic"
            $table->string('tagline', 200)->nullable();     // "Full syllabus access"
            $table->text('description')->nullable();
            $table->json('features')->nullable();           // ["…", "…"]
            $table->unsignedInteger('monthly_price')->default(0); // in rupees
            $table->unsignedInteger('yearly_price')->default(0);  // in rupees
            $table->unsignedSmallInteger('trial_days')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
