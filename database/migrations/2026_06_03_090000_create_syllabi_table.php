<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('syllabi', function (Blueprint $table) {
            $table->id();
            $table->string('board', 30)->index();   // CBSE / ICSE / STATE_MH / STATE_KA / ...
            $table->string('grade', 10)->index();   // 1..12 (string for flexibility)
            $table->string('name', 120);            // "CBSE Grade 9"
            $table->string('slug', 140)->unique();  // "cbse-grade-9"
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['board', 'grade']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('syllabi');
    }
};
