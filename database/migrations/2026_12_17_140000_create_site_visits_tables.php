<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mesure d'audience maison (sans cookie ni service externe).
 *  - site_visits     : une ligne par page vue publique, conservée 90 jours ;
 *  - site_visit_days : agrégats journaliers, conservés indéfiniment.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->date('visited_on');                       // jour (heure de Kinshasa)
            $table->unsignedTinyInteger('hour');              // 0-23, pour les heures d'affluence
            $table->char('visitor', 32);                      // empreinte HMAC(IP + navigateur + jour) : jamais l'IP en clair
            $table->string('path', 255);
            $table->string('referrer_host', 120)->nullable(); // domaine d'origine, null = accès direct
            $table->string('device', 10);                     // mobile, tablet, desktop
            $table->string('browser', 20);
            $table->timestamp('created_at')->nullable();

            $table->index(['visited_on', 'visitor']);
            $table->index(['visited_on', 'path']);
        });

        Schema::create('site_visit_days', function (Blueprint $table) {
            $table->id();
            $table->date('day')->unique();
            $table->unsignedInteger('page_views')->default(0);
            $table->unsignedInteger('visitors')->default(0);
            $table->json('top_pages')->nullable();   // { chemin: vues }
            $table->json('sources')->nullable();     // { domaine|direct: vues }
            $table->json('devices')->nullable();     // { mobile|tablet|desktop: visiteurs }
            $table->json('browsers')->nullable();    // { navigateur: visiteurs }
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visit_days');
        Schema::dropIfExists('site_visits');
    }
};
