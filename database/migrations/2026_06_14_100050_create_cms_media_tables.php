<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('media_folders')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('slug', 140);
            $table->timestamps();
        });

        // Catalogues uploads made through the CMS media manager. Files themselves
        // are stored by FileUploadService (public_html/cloud/...); this is metadata + SEO.
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_folder_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->string('disk', 30)->default('cloud');
            $table->string('path', 255);                       // stored relative path
            $table->string('url', 255);                        // served URL
            $table->string('mime', 120)->nullable();
            $table->unsignedBigInteger('size')->default(0);    // bytes
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt', 255)->nullable();            // accessibility / SEO
            $table->string('title', 255)->nullable();
            $table->string('original_name', 255)->nullable();
            $table->timestamps();

            $table->index('media_folder_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
        Schema::dropIfExists('media_folders');
    }
};
