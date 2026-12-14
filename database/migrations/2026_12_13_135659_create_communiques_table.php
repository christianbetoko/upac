<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // Auteur de la publication
            $table->string('title');
            $table->string('slug', 191)->unique();
            $table->string('reference')->nullable(); // Ex : N°012/UPAC/SGA/2026
            $table->string('category')->default('administratif'); // academique, administratif, admissions, examens, vie_etudiante, autre
            $table->text('summary')->nullable(); // Résumé affiché dans la liste
            $table->longText('content')->nullable(); // Texte du communiqué (optionnel si document joint)
            $table->string('document')->nullable(); // PDF ou image du communiqué signé
            $table->string('document_name')->nullable(); // Nom d'origine du fichier
            $table->string('signatory')->nullable(); // Ex : Le Secrétaire Général Académique
            $table->date('published_at');
            $table->boolean('is_pinned')->default(false); // Épinglé / important : affiché en premier
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('downloads_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communiques');
    }
};
