<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Public "interested student" enquiries (lead capture) — reviewed by super admin.
        Schema::create('student_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('grade', 20)->nullable();
            $table->string('board', 40)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('school_name')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new'); // new | contacted | enrolled | closed
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_enquiries');
    }
};
