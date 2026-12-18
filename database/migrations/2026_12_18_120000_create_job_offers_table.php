<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rubrique Carrières : stages, emplois pour étudiants et diplômés, recrutements de l'université.
        Schema::create('job_offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type', 80)->index();
            $table->string('organization')->nullable();
            $table->string('location')->nullable();
            $table->string('contract')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->longText('requirements')->nullable();
            $table->text('how_to_apply')->nullable();
            $table->string('apply_url')->nullable();
            $table->string('apply_email')->nullable();
            $table->date('deadline')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
        });

        // Liste de référence « Types d'offres », modifiable dans le backoffice
        if (Schema::hasTable('lookup_options')) {
            $now = now();
            foreach ([['stage', 'Stage', 'ri-briefcase-line'], ['emploi', 'Emploi', 'ri-user-star-line'], ['recrutement_upac', 'Recrutement à l\'UPAC', 'ri-building-4-line']] as $i => [$value, $label, $icon]) {
                DB::table('lookup_options')->insertOrIgnore([
                    'list' => 'job_type', 'value' => $value, 'label' => $label, 'icon' => $icon, 'color' => null,
                    'sort' => $i + 1, 'is_active' => true, 'is_system' => false, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            \App\Models\LookupOption::flush(); // les listes sont mises en cache
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_offers');
        if (Schema::hasTable('lookup_options')) {
            DB::table('lookup_options')->where('list', 'job_type')->delete();
        }
    }
};
