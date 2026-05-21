<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();
            $table->string('category')->default('Masoko')->index();
            $table->string('image_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->string('status')->default('published')->index();
            $table->timestamps();
        });

        Schema::create('event_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('location')->nullable();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->string('image_url')->nullable();
            $table->string('status')->default('published')->index();
            $table->timestamps();
        });

        Schema::create('weather_reports', function (Blueprint $table) {
            $table->id();
            $table->string('region')->index();
            $table->string('condition');
            $table->decimal('temperature_c', 5, 2)->default(0);
            $table->unsignedInteger('humidity')->default(0);
            $table->decimal('wind_speed_kph', 6, 2)->default(0);
            $table->unsignedInteger('rainfall_probability')->default(0);
            $table->text('advisory')->nullable();
            $table->date('forecast_date');
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->string('location')->nullable();
            $table->longText('message');
            $table->string('video_url')->nullable();
            $table->string('avatar_url')->nullable();
            $table->string('status')->default('published')->index();
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('caption')->nullable();
            $table->string('type')->default('image');
            $table->string('url');
            $table->string('thumbnail_url')->nullable();
            $table->date('event_date')->nullable();
            $table->string('status')->default('published')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('weather_reports');
        Schema::dropIfExists('event_items');
        Schema::dropIfExists('news_items');
    }
};
