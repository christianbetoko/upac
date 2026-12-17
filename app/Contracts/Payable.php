<?php

namespace App\Contracts;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/** Élément qui peut être payé via le journal des transactions (dossier d'admission, inscription à un événement…). */
interface Payable
{
    public function payments(): MorphMany;

    /** Libellé court pour la Finance, ex. « Frais d'inscription · ABCUPAC123 ». */
    public function paymentLabel(): string;

    public function payerName(): string;

    public function payerEmail(): ?string;

    /** Appelé une seule fois quand un paiement est confirmé (mise à jour du dossier, reçu par email…). */
    public function onPaymentSucceeded(Payment $payment): void;

    /** Appelé quand la dernière tentative échoue ou expire. */
    public function onPaymentFailed(Payment $payment): void;
}
