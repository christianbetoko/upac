<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\PaymentManager;
use Illuminate\Console\Command;

/**
 * Filet de sécurité si le webhook FlexPay n'arrive pas : revérifie les paiements en attente,
 * fait expirer ceux qui n'ont pas été validés à temps et rattrape les confirmations tardives (48 h).
 */
class SyncPayments extends Command
{
    protected $signature = 'payments:sync {--limit=40 : Nombre maximum de transactions vérifiées par passage}';

    protected $description = 'Revérifie auprès de FlexPay les paiements encore en attente';

    public function handle(PaymentManager $payments): int
    {
        if (! $payments->isAvailable()) {
            $this->warn('FlexPay n\'est pas configuré.');

            return self::SUCCESS;
        }

        $pending = Payment::query()
            ->where('provider', 'flexpay')
            ->where(fn ($q) => $q->whereIn('status', Payment::OPEN)
                ->orWhere(fn ($q) => $q->where('status', 'expired')->whereNotNull('order_number')))
            ->where('created_at', '>=', now()->subHours(PaymentManager::LATE_CONFIRMATION_HOURS))
            // Pas plus d'une vérification par minute et par transaction (déjà interrogée par l'écran de suivi)
            ->where(fn ($q) => $q->whereNull('checked_at')->orWhere('checked_at', '<=', now()->subMinute()))
            ->orderBy('checked_at')
            ->limit((int) $this->option('limit'))
            ->get();

        $counts = [];
        foreach ($pending as $payment) {
            $status = $payments->sync($payment);
            $counts[$status] = ($counts[$status] ?? 0) + 1;
        }

        // Au-delà de 48 h, une demande toujours ouverte est close définitivement.
        $closed = Payment::whereIn('status', Payment::OPEN)
            ->where('created_at', '<', now()->subHours(PaymentManager::LATE_CONFIRMATION_HOURS))
            ->update(['status' => 'expired', 'failure_reason' => 'Aucune confirmation reçue de FlexPay.']);

        $this->info($pending->count() . ' transaction(s) vérifiée(s)' . ($counts ? ' : ' . collect($counts)->map(fn ($n, $s) => "$s=$n")->implode(', ') : '') . ($closed ? " · $closed close(s)" : ''));

        return self::SUCCESS;
    }
}
