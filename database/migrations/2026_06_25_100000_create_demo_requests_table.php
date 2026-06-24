<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "Book a Demo" registrations from the public site — School or Student.
        // One table, discriminated by `type`; type-specific fields are nullable.
        Schema::create('demo_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10);            // school | student
            $table->string('name');                // contact person / student name
            $table->string('email');
            $table->string('phone', 20);
            $table->string('city', 80)->nullable();
            $table->string('board', 40)->nullable(); // CBSE | ICSE | State | Other

            // School-specific
            $table->string('organization')->nullable();   // school / institution name
            $table->string('designation', 80)->nullable(); // Principal, Coordinator, etc.
            $table->string('student_count', 30)->nullable();

            // Student-specific
            $table->string('grade', 30)->nullable();        // class / grade

            $table->text('message')->nullable();
            $table->string('status', 20)->default('new');   // new | contacted | scheduled | closed
            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_requests');
    }
};
