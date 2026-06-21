<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();   // the teacher
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();    // B2B: a specific class
            $table->foreignId('syllabus_id')->nullable()->constrained('syllabi')->nullOnDelete(); // B2C: a syllabus
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->timestamp('scheduled_at');
            $table->unsignedSmallInteger('duration_min')->default(45);
            $table->string('provider', 20)->default('jitsi');        // jitsi, zoom, meet, teams, external
            $table->string('meeting_url')->nullable();
            $table->string('meeting_room', 80)->nullable();           // Jitsi room id; useful for embedding
            $table->string('recording_url')->nullable();
            $table->string('status', 20)->default('scheduled');       // scheduled | cancelled | ended
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['scheduled_at']);
            $table->index(['class_id', 'scheduled_at']);
            $table->index(['syllabus_id', 'scheduled_at']);
        });

        Schema::create('live_class_attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('live_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->timestamps();
            $table->unique(['live_class_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_class_attendees');
        Schema::dropIfExists('live_classes');
    }
};
