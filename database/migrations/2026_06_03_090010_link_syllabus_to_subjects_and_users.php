<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->foreignId('syllabus_id')->nullable()->after('school_id')
                ->constrained('syllabi')->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('syllabus_id')->nullable()->after('school_id')
                ->constrained('syllabi')->nullOnDelete();
        });

        Schema::create('school_syllabus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('syllabus_id')->constrained('syllabi')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['school_id', 'syllabus_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_syllabus');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('syllabus_id');
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('syllabus_id');
        });
    }
};
