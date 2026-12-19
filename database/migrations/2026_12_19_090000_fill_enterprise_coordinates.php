<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Position du campus de l'UPAC (Mont-Ngafula), reprise de la carte du site.
 * Ne remplit que des champs vides : une position déjà saisie dans le backoffice est conservée.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('enterprises') || ! Schema::hasColumns('enterprises', ['latitude', 'longitude'])) {
            return;
        }

        DB::table('enterprises')
            ->where(fn ($q) => $q->whereNull('latitude')->orWhere('latitude', ''))
            ->update(['latitude' => '-4.4353996']);

        DB::table('enterprises')
            ->where(fn ($q) => $q->whereNull('longitude')->orWhere('longitude', ''))
            ->update(['longitude' => '15.2578200']);
    }

    public function down(): void
    {
        // Données : rien à annuler
    }
};
