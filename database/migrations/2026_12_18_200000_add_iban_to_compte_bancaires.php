<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Comptes bancaires : IBAN, pour les paiements depuis l'étranger. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('compte_bancaires', 'iban')) {
            Schema::table('compte_bancaires', function (Blueprint $table) {
                $table->string('iban', 40)->nullable()->after('swift');
            });
        }
    }

    public function down(): void
    {
        Schema::table('compte_bancaires', function (Blueprint $table) {
            $table->dropColumn('iban');
        });
    }
};
