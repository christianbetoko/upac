<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Comptes bancaires : informations nécessaires à leur affichage public (bloc « Comment payer »). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('compte_bancaires', function (Blueprint $table) {
            if (! Schema::hasColumn('compte_bancaires', 'holder')) {
                $table->string('holder', 160)->nullable()->after('number');
                $table->string('currency', 10)->nullable()->after('holder');
                $table->string('swift', 20)->nullable()->after('currency');
                $table->string('purpose', 160)->nullable()->after('swift');
                $table->unsignedInteger('sort')->default(0)->after('status');
                $table->json('translations')->nullable()->after('sort');
            }
        });
    }

    public function down(): void
    {
        Schema::table('compte_bancaires', function (Blueprint $table) {
            $table->dropColumn(['holder', 'currency', 'swift', 'purpose', 'sort', 'translations']);
        });
    }
};
