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
        $logo = public_path('assets/images/logo.png');

        return Pdf::loadView('pdf.payment-receipt', [
            'payment' => $payment,
            'payable' => $payment->payable,
            'logo' => self::logo($logo),
        ])->setOption('isFontSubsettingEnabled', true)->setPaper('a5', 'portrait');
    }

    public static function content(Payment $payment): string
    {
        return self::pdf($payment)->output();
    }

    /** Logo réduit (120 px) pour garder un reçu léger en pièce jointe. */
    protected static function logo(string $path): ?string
    {
        if (! is_file($path)) {
            return null;
        }

        return cache()->rememberForever('payment-receipt-logo:' . filemtime($path), function () use ($path) {
            if (! function_exists('imagecreatefrompng') || ! ($src = @imagecreatefrompng($path))) {
                return 'data:image/png;base64,' . base64_encode(file_get_contents($path));
            }
            $w = imagesx($src);
            $h = imagesy($src);
            $nw = 120;
            $nh = (int) round($h * $nw / $w);
            $dst = imagecreatetruecolor($nw, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
            ob_start();
            imagepng($dst, null, 9);

            return 'data:image/png;base64,' . base64_encode(ob_get_clean());
        });
    }
}
