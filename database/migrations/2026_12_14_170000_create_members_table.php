<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membres de l'UPAC (direction, personnel, corps académique, alumni) affichés dans les pages statiques.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 30)->index();
            $table->string('role')->nullable()->comment('Fonction / titre');
            $table->string('department')->nullable()->comment('Service, faculté ou département');
            $table->string('country', 80)->nullable();
            $table->string('photo')->nullable();
            $table->string('headline')->nullable()->comment('Titre du témoignage ou accroche');
            $table->text('bio')->nullable()->comment('Biographie ou témoignage');
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
