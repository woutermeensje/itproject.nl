<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pagina's uit WordPress. 'path' is de URL zonder slashes, bijv. "hardware-uitrol" ('' = homepage).
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wp_id')->unique();
            $table->string('type')->default('page'); // page | post
            $table->string('template')->nullable();
            $table->string('path')->unique();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('image')->nullable();
            $table->boolean('has_form')->default(false);
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // Berichten via het contactformulier
        Schema::create('contact_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('source_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_requests');
        Schema::dropIfExists('pages');
    }
};
