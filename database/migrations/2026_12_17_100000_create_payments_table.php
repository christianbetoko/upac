<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Journal des transactions : chaque tentative de paiement (FlexPay ou guichet) est conservée,
 * avec son statut, la réponse du prestataire et les dates. Base de la gestion Finance.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->morphs('payable');                       // Admission, EventParticipant…
            $table->string('reference', 40)->unique();       // référence envoyée à FlexPay
            $table->string('order_number', 80)->nullable()->index();
            $table->string('provider', 20)->default('flexpay'); // flexpay | manual
            $table->string('method', 20);                    // mobile_money | card | cash | bank
            $table->string('phone', 20)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('description')->nullable();
            $table->string('status', 20)->default('initiated')->index(); // initiated | pending | paid | failed | expired | cancelled | review
            $table->string('failure_reason')->nullable();
            $table->string('provider_code', 20)->nullable();
            $table->string('provider_message')->nullable();
            $table->json('provider_payload')->nullable();
            $table->unsignedInteger('check_count')->default(0);
            $table->timestamp('checked_at')->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->timestamp('expires_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete(); // paiement saisi au guichet
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        $this->backfill();
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }

    /** Reprend l'historique : paiements confirmés et paiements encore en attente chez FlexPay. */
    private function backfill(): void
    {
        $now = now();

        DB::table('admissions')
            ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere(fn ($q) => $q->where('payment_status', 'pending')->whereNotNull('order_number')))
            ->orderBy('id')
            ->get()
            ->each(function ($a) use ($now) {
                DB::table('payments')->insert([
                    'payable_type' => 'App\\Models\\Admission',
                    'payable_id' => $a->id,
                    'reference' => substr($a->code . '-HIST' . $a->id, 0, 40),
                    'order_number' => $a->order_number,
                    'provider' => in_array($a->payment_method, ['mobile_money', 'card'], true) ? 'flexpay' : 'manual',
                    'method' => $a->payment_method ?: 'mobile_money',
                    'phone' => $a->payment_phone,
                    'amount' => $a->amount_paid ?? (float) config('services.flexpay.admission_fee', 50),
                    'currency' => $a->payment_currency ?: 'USD',
                    'description' => "Frais d'inscription - " . $a->code,
                    'status' => $a->payment_status,
                    'paid_at' => $a->paid_at,
                    'created_at' => $a->updated_at ?? $now,
                    'updated_at' => $now,
                ]);
            });

        DB::table('event_participants')
            ->join('events', 'events.id', '=', 'event_participants.event_id')
            ->where(fn ($q) => $q->where('event_participants.payment_status', 'paid')->orWhere(fn ($q) => $q->where('event_participants.payment_status', 'pending')->whereNotNull('event_participants.order_number')))
            ->select('event_participants.*', 'events.ticket_price', 'events.money', 'events.title as event_title')
            ->orderBy('event_participants.id')
            ->get()
            ->each(function ($p) use ($now) {
                DB::table('payments')->insert([
                    'payable_type' => 'App\\Models\\EventParticipant',
                    'payable_id' => $p->id,
                    'reference' => substr($p->reference . '-HIST' . $p->id, 0, 40),
                    'order_number' => $p->order_number,
                    'provider' => 'flexpay',
                    'method' => $p->payment_method ?: 'mobile_money',
                    'phone' => $p->phone,
                    'amount' => $p->amount_paid ?? $p->ticket_price ?? 0,
                    'currency' => $p->money ?: 'USD',
                    'description' => mb_substr('Inscription - ' . $p->event_title, 0, 255),
                    'status' => $p->payment_status,
                    'paid_at' => $p->paid_at,
                    'created_at' => $p->updated_at ?? $now,
                    'updated_at' => $now,
                ]);
            });
    }
};
