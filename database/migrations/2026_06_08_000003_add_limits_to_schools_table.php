<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->unsignedInteger('max_teachers')->default(10)->after('plan');
            $table->unsignedInteger('max_students')->default(500)->after('max_teachers');
            // Per-student daily AI token allowance (0 = use platform default).
            $table->unsignedInteger('ai_daily_token_limit')->default(5000)->after('max_students');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['max_teachers', 'max_students', 'ai_daily_token_limit']);
        });
    }
};
