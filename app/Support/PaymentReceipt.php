<?php

namespace App\Support;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

/** Reçu PDF d'un paiement confirmé (joint aux emails, téléchargeable depuis le site et le backoffice). */
class PaymentReceipt
{
    public static function filename(Payment $payment): string
    {
        return 'Recu-UPAC-' . $payment->reference . '.pdf';
    }

    public static function pdf(Payment $payment)
    {
        $payment->loadMissing('payable');

        return Pdf::loadView('pdf.payment-receipt', [
            'payment' => $payment,
            'payable' => $payment->payable,
            'logo' => Brand::logoDataUri(140),
        ])->setPaper('a5', 'portrait');
    }

    public static function content(Payment $payment): string
    {
        return self::pdf($payment)->output();
    }
}
