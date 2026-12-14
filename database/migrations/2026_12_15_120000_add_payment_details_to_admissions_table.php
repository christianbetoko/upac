<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Détails du paiement des frais d'inscription (FlexPay).
     * payment_status : unpaid (dossier envoyé sans paiement) | pending | paid | failed
     */
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            // « unpaid » : dossier envoyé sans paiement (l'ancienne énumération ne le permettait pas)
            $table->string('payment_status', 20)->default('unpaid')->change();
            // Le postnom est facultatif dans le formulaire : l'envoi plantait quand il était vide
            $table->string('middle_name')->nullable()->change();
            $table->string('payment_method', 20)->nullable()->after('payment_status');
            $table->string('payment_phone', 20)->nullable()->after('payment_method');
            $table->decimal('amount_paid', 10, 2)->nullable()->after('payment_phone');
            $table->string('payment_currency', 3)->nullable()->after('amount_paid');
            $table->timestamp('paid_at')->nullable()->after('payment_currency');
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_phone', 'amount_paid', 'payment_currency', 'paid_at']);
        });

        DB::table('admissions')->where('payment_status', 'unpaid')->update(['payment_status' => 'pending']);

        Schema::table('admissions', function (Blueprint $table) {
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending')->change();
        });
    }
};
