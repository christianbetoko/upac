<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Collecte des programmes de cours : une demande par filière et par niveau, remplie par un lien privé. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_requests', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('level_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('pending');
            $table->date('due_date')->nullable();
            $table->string('respondent_name', 160)->nullable();
            $table->string('respondent_role', 160)->nullable();
            $table->string('respondent_email', 160)->nullable();
            $table->string('respondent_phone', 40)->nullable();
            $table->json('data')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('imported_at')->nullable();
            $table->timestamps();
            $table->unique(['department_id', 'level_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_requests');
    }
};
