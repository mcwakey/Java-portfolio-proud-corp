<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artist_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Java Cristal Gaga');
            $table->string('artistic_identity')->nullable();
            $table->string('intro')->nullable();
            $table->longText('biography')->nullable();
            $table->text('origin')->nullable();
            $table->longText('career_journey')->nullable();
            $table->string('artistic_style')->nullable();
            $table->string('visual_identity')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('portrait_image')->nullable();
            $table->string('booking_email')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('whatsapp_link')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('spotify_url')->nullable();
            $table->string('apple_music_url')->nullable();
            $table->string('shazam_url')->nullable();
            $table->timestamps();
        });

        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('song')->index();
            $table->string('title');
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->string('cover_image')->nullable();
            $table->text('description')->nullable();
            $table->string('youtube_link')->nullable();
            $table->string('spotify_link')->nullable();
            $table->string('apple_music_link')->nullable();
            $table->string('shazam_link')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('youtube_url');
            $table->string('category')->nullable()->index();
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('caption')->nullable();
            $table->string('category')->nullable()->index();
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('news_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('featured_image')->nullable();
            $table->longText('content');
            $table->string('status')->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('filmographies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->string('role')->nullable();
            $table->text('description')->nullable();
            $table->string('poster_image')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('date')->nullable()->index();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->string('ticket_link')->nullable();
            $table->string('status')->default('upcoming')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->longText('message');
            $table->string('status')->default('unread')->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('group')->default('general')->index();
            $table->string('type')->default('text');
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('events');
        Schema::dropIfExists('filmographies');
        Schema::dropIfExists('news_posts');
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('songs');
        Schema::dropIfExists('artist_profiles');
    }
};