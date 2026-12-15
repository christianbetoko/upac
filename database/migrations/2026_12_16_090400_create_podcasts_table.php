<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Médiathèque : épisodes de podcast et interviews (audio téléversé ou lien YouTube/Spotify/SoundCloud). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('podcasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug', 191)->unique();
            $table->string('type', 20)->default('podcast');
            $table->unsignedSmallInteger('episode_number')->nullable();
            $table->string('guest_name')->nullable();
            $table->string('guest_role')->nullable();
            $table->string('guest_photo')->nullable();
            $table->string('host_name')->nullable();
            $table->string('summary', 500)->nullable();
            $table->longText('content')->nullable();
            $table->string('cover')->nullable();
            $table->string('audio_file')->nullable();
            $table->string('media_url')->nullable();
            $table->string('duration', 12)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('published');
            $table->date('published_at');
            $table->unsignedInteger('plays_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('podcasts');
    }
};
