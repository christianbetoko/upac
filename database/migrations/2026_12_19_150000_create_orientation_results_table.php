<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Résultats anonymes du quiz d'orientation (ni adresse IP, ni e-mail, ni nom). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orientation_results', function (Blueprint $table) {
            $table->id();
            $table->string('top1', 80)->index();
            $table->string('top2', 80)->nullable();
            $table->string('top3', 80)->nullable();
            $table->string('level', 10)->nullable();
            $table->boolean('works')->default(false);
            $table->string('locale', 5)->default('fr');
            $table->json('answers')->nullable();
            $table->timestamp('emailed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orientation_results');
    }
};
