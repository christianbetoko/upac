<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Permet d'ouvrir / fermer les inscriptions en ligne depuis le back-office
            $table->boolean('registration_enabled')->default(true)->after('available_tickets');
        });

        Schema::table('event_participants', function (Blueprint $table) {
            // Un même email peut s'inscrire à plusieurs événements, mais une seule fois par événement
            $table->dropUnique(['email']);
            $table->unique(['event_id', 'email']);

            // Paiement FlexPay pour les événements payants
            $table->string('reference', 50)->nullable()->unique()->after('event_id'); // Référence envoyée à FlexPay
            $table->enum('payment_status', ['free', 'pending', 'paid', 'failed'])->default('free')->after('status');
            $table->string('payment_method')->nullable()->after('payment_status'); // mobile_money | card | manual
            $table->string('order_number')->nullable()->index()->after('payment_method'); // orderNumber FlexPay
            $table->timestamp('paid_at')->nullable()->after('amount_paid');
        });
    }

    public function down(): void
    {
        Schema::table('event_participants', function (Blueprint $table) {
            $table->dropColumn(['reference', 'payment_status', 'payment_method', 'order_number', 'paid_at']);
        });

        Schema::table('event_participants', function (Blueprint $table) {
            // La clé étrangère event_id utilise l'unique composite : on la retire le temps du changement
            $table->dropForeign(['event_id']);
            $table->dropUnique(['event_id', 'email']);
            $table->unique('email');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('registration_enabled');
        });
    }
};
