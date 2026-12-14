<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('document')->nullable()->after('image_cover');
            $table->string('document_name')->nullable()->after('document');
            $table->string('document_title')->nullable()->after('document_name');
            $table->unsignedInteger('downloads_count')->default(0)->after('views_count');
        });

        Schema::table('event_speaker_relations', function (Blueprint $table) {
            $table->unsignedInteger('sort')->default(0)->after('role');
            $table->unique(['event_id', 'speaker_id']);
        });
    }

    public function down(): void
    {
        Schema::table('event_speaker_relations', function (Blueprint $table) {
            // L'index unique sert aussi à la clé étrangère event_id : on la recrée autour
            $table->dropForeign(['event_id']);
            $table->dropUnique(['event_id', 'speaker_id']);
            $table->dropColumn('sort');
        });

        Schema::table('event_speaker_relations', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['document', 'document_name', 'document_title', 'downloads_count']);
        });
    }
};
