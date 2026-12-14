<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Anciens étudiants de l'UPAC (page « Nos alumni » et blocs Témoignages).
     */
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('photo')->nullable();
            $table->string('degree')->nullable()->comment('Diplôme obtenu à l\'UPAC');
            $table->string('faculty')->nullable()->comment('Faculté / filière');
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->string('country', 80)->nullable();
            $table->string('current_position')->nullable()->comment('Fonction actuelle');
            $table->string('headline')->nullable()->comment('Titre du témoignage');
            $table->text('testimony')->nullable();
            $table->boolean('is_featured')->default(false)->comment('Mis en avant');
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
