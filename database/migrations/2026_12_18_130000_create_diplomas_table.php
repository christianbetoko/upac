<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Registre des diplômes et attestations délivrés, vérifiables en ligne par code ou QR code.
        Schema::create('diplomas', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('document_type', 80)->index();
            $table->string('holder_name');
            $table->string('student_number', 60)->nullable();
            $table->string('degree', 80)->nullable();
            $table->string('program_title');
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('mention', 120)->nullable();
            $table->string('academic_year', 20)->nullable();
            $table->date('issued_at');
            $table->string('status', 20)->default('valid')->index();
            $table->string('revoked_reason')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('checks_count')->default(0);
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('lookup_options')) {
            $now = now();
            foreach ([['diplome', 'Diplôme'], ['releve_notes', 'Relevé de notes'], ['attestation_reussite', 'Attestation de réussite'], ['attestation_frequentation', 'Attestation de fréquentation']] as $i => [$value, $label]) {
                DB::table('lookup_options')->insertOrIgnore([
                    'list' => 'document_type', 'value' => $value, 'label' => $label, 'icon' => null, 'color' => null,
                    'sort' => $i + 1, 'is_active' => true, 'is_system' => false, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            \App\Models\LookupOption::flush();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('diplomas');
        if (Schema::hasTable('lookup_options')) {
            DB::table('lookup_options')->where('list', 'document_type')->delete();
        }
    }
};
