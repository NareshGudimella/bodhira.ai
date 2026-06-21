<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Global, key/value site configuration grouped by area. One row per setting.
        // value is JSON so we can store scalars, arrays (footer columns) or objects (colors).
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 40)->index();          // general | brand | contact | seo | footer | theme
            $table->string('key', 80);                       // site_name, logo_light, primary_color, ga_id, ...
            $table->json('value')->nullable();
            $table->string('type', 20)->default('text');     // text | textarea | image | color | boolean | json | code
            $table->string('label', 120)->nullable();        // human label for the admin form
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['group', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
