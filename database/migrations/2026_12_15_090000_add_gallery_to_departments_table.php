<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Photos de la page publique d'une filière, chacune rattachée à une section
     * (présentation, cours & pratique, débouchés, vie de la filière).
     */
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->json('gallery')->nullable()->after('partners');
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn('gallery');
        });
    }
};
