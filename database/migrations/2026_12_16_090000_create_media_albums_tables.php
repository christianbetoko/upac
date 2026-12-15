<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Médiathèque : albums photos et leurs photos. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_albums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug', 191)->unique();
            $table->text('description')->nullable();
            $table->string('cover')->nullable();
            $table->string('category', 40)->default('campus');
            $table->date('event_date')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('published');
            $table->date('published_at');
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });

        Schema::create('media_album_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_album_id')->constrained()->cascadeOnDelete();
            $table->string('image');
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['media_album_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_album_photos');
        Schema::dropIfExists('media_albums');
    }
};
