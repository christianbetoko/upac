<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enterprises', function (Blueprint $table) {
            // Mention « Propulsé par Christian Betoko » en bas du footer (affichée par défaut).
            $table->boolean('show_credit')->default(true)->after('is_maintenance');
        });
    }

    public function down(): void
    {
        Schema::table('enterprises', function (Blueprint $table) {
            $table->dropColumn('show_credit');
        });
    }
};
