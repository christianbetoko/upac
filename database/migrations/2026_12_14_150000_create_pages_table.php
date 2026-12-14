<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pages statiques du site (À propos, Historique, Gouvernance...) entièrement modifiables dans Filament.
     * Le contenu est une suite de blocs (texte, message, équipe, témoignages, galerie...).
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('menu_group', 60)->nullable()->comment("Rubrique (pour l'admin et le fil d'Ariane)");
            $table->string('eyebrow')->nullable();
            $table->string('subtitle', 500)->nullable();
            $table->string('hero_image')->nullable();
            $table->json('sections')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
