<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A public marketing page (home, about, features, contact, ...).
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();           // 'home', 'about', 'features'
            $table->string('name', 160);                      // admin-facing name
            $table->string('template', 40)->default('default');
            $table->string('status', 20)->default('draft');   // draft | published
            $table->boolean('is_system')->default(false);      // system pages can't be deleted (home, contact)

            // SEO / sharing
            $table->string('meta_title', 180)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('meta_keywords', 320)->nullable();
            $table->string('og_image', 255)->nullable();
            $table->json('schema')->nullable();                // JSON-LD structured data
            $table->boolean('noindex')->default(false);

            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // Ordered content blocks that make up a page. `data` holds type-specific fields.
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->string('type', 40);                        // hero | about | stats | services | features | promo | testimonials | faq | cta | logos | team | rich_text
            $table->string('key', 60)->nullable();             // optional stable anchor/id
            $table->string('eyebrow', 160)->nullable();        // small label above heading
            $table->string('heading', 255)->nullable();
            $table->string('subheading', 500)->nullable();
            $table->text('body')->nullable();
            $table->string('media_url', 255)->nullable();
            $table->json('data')->nullable();                  // buttons, items, settings — type specific
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['page_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('pages');
    }
};
