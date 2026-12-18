<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Contenus traduisibles (version anglaise saisie dans le backoffice). */
    protected array $tables = ['pages', 'departments', 'programs', 'faqs', 'category_faqs', 'menu_items', 'lookup_options', 'job_offers', 'faculties'];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && ! Schema::hasColumn($table, 'translations')) {
                Schema::table($table, fn (Blueprint $t) => $t->json('translations')->nullable());
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'translations')) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('translations'));
            }
        }
    }
};
