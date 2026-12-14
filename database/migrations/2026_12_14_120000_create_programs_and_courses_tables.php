<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contenu de la page publique d'une filière (département), modifiable dans le backoffice
        Schema::table('departments', function (Blueprint $table) {
            $table->string('tagline')->nullable()->after('name');
            $table->longText('content')->nullable()->after('description');
            $table->json('key_figures')->nullable()->after('content');
            $table->json('highlights')->nullable()->after('key_figures');
            $table->json('partners')->nullable()->after('highlights');
            $table->json('admission_steps')->nullable()->after('partners');
            $table->string('contact_phone')->nullable()->after('admission_steps');
            $table->string('contact_email')->nullable()->after('contact_phone');
            $table->string('location')->nullable()->after('contact_email');
            $table->string('meta_description', 300)->nullable()->after('location');
            $table->unsignedInteger('sort')->default(0)->after('status');
        });

        // Parcours / diplômes d'une filière (Licence, Master...)
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('name');
            $table->string('short_name', 60)->nullable();
            $table->string('slug', 191)->unique();
            $table->string('degree', 30)->default('licence');
            $table->string('mention')->nullable();
            $table->string('diploma')->nullable();
            $table->unsignedTinyInteger('duration_years')->nullable();
            $table->unsignedSmallInteger('credits')->nullable();
            $table->string('hours_label')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->json('skills')->nullable();
            $table->json('careers')->nullable();
            $table->json('key_courses')->nullable();
            $table->json('specialties')->nullable();
            $table->longText('admission_requirements')->nullable();
            $table->string('apply_url')->nullable();
            $table->string('image')->nullable();
            $table->string('document')->nullable();
            $table->string('document_name')->nullable();
            $table->string('document_title')->nullable();
            $table->unsignedInteger('downloads_count')->default(0);
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Unités d'enseignement (UE / EC) d'un parcours, par semestre
        Schema::create('program_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->unsignedTinyInteger('semester');
            $table->string('unit_type', 30)->nullable();
            $table->string('code', 30)->nullable();
            $table->string('group_title')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('cm_hours')->default(0);
            $table->unsignedSmallInteger('td_hours')->default(0);
            $table->unsignedSmallInteger('tp_hours')->default(0);
            $table->unsignedTinyInteger('credits')->default(0);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['program_id', 'semester', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_courses');
        Schema::dropIfExists('programs');

        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn([
                'tagline', 'content', 'key_figures', 'highlights', 'partners', 'admission_steps',
                'contact_phone', 'contact_email', 'location', 'meta_description', 'sort',
            ]);
        });
    }
};
