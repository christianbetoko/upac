<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rôles des comptes du backoffice (plusieurs par compte), définis dans App\Support\BackofficeRoles.
 * Les super-administrateurs (is_admin) gardent tous les droits.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'roles')) {
            Schema::table('users', function (Blueprint $table) {
                $table->json('roles')->nullable()->after('is_admin');
            });
        }

        // Ancienne colonne « role » (un seul rôle) d'une version de développement
        if (Schema::hasColumn('users', 'role')) {
            \Illuminate\Support\Facades\DB::table('users')->whereNotNull('role')->where('role', '!=', '')
                ->orderBy('id')->each(function ($u) {
                    \Illuminate\Support\Facades\DB::table('users')->where('id', $u->id)->update(['roles' => json_encode([$u->role])]);
                });
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('roles');
        });
    }
};
