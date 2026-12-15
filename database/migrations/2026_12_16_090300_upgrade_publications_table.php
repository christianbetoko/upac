<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Publications & revues : la table d'origine (vide) est complétée pour décrire
 * de vraies publications scientifiques (type, revue, DOI, résumé, PDF ou lien...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
            $table->string('image')->nullable()->change();
            $table->string('file')->nullable()->change();
            $table->string('slug', 191)->change();
            $table->dropColumn(['publication_date', 'status']);
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->unique('slug');
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('type', 30)->default('article')->after('slug');
            $table->string('journal')->nullable()->after('author');
            $table->string('volume', 50)->nullable()->after('journal');
            $table->string('issue', 50)->nullable()->after('volume');
            $table->string('pages', 50)->nullable()->after('issue');
            $table->string('doi')->nullable()->after('pages');
            $table->string('isbn', 40)->nullable()->after('doi');
            $table->string('keywords')->nullable()->after('isbn');
            $table->string('external_url')->nullable()->after('file');
            $table->string('file_name')->nullable()->after('file');
            $table->date('published_at')->nullable()->after('external_url');
            $table->boolean('is_featured')->default(false)->after('published_at');
            $table->string('status', 20)->default('published')->after('is_featured');
            $table->unsignedInteger('views_count')->default(0)->after('status');
            $table->unsignedInteger('downloads_count')->default(0)->after('views_count');

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropUnique(['slug']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn(['type', 'journal', 'volume', 'issue', 'pages', 'doi', 'isbn', 'keywords', 'external_url', 'file_name', 'published_at', 'is_featured', 'status', 'views_count', 'downloads_count']);
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->string('publication_date')->nullable();
            $table->boolean('status')->default(true);
        });
    }
};
