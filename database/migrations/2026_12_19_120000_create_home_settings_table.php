<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Contenu de la page d'accueil (une seule ligne) et réglages des diapositives. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_settings', function (Blueprint $table) {
            $table->id();
            $table->json('content')->nullable();
            $table->timestamps();
        });

        Schema::table('slides', function (Blueprint $table) {
            if (! Schema::hasColumn('slides', 'kicker')) {
                $table->string('kicker', 120)->nullable()->after('name');
            }
            if (! Schema::hasColumn('slides', 'button_label')) {
                $table->string('button_label', 60)->nullable()->after('link');
            }
            if (! Schema::hasColumn('slides', 'image_position')) {
                $table->string('image_position', 20)->default('center')->after('image');
            }
            if (! Schema::hasColumn('slides', 'sort')) {
                $table->unsignedInteger('sort')->default(0)->after('status');
            }
            if (! Schema::hasColumn('slides', 'translations')) {
                $table->json('translations')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_settings');
        Schema::table('slides', function (Blueprint $table) {
            $table->dropColumn(['kicker', 'button_label', 'image_position', 'sort', 'translations']);
        });
    }
};
