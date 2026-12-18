<?php

namespace App\Support;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

/**
 * QR code en PNG dessiné avec GD : ne dépend pas de l'extension Imagick
 * (absente sur certains serveurs, ce qui faisait échouer la génération en PNG).
 */
class QrPng
{
    public static function make(string $text, int $size = 240, int $margin = 2): string
    {
        $matrix = Encoder::encode($text, ErrorCorrectionLevel::H(), 'UTF-8')->getMatrix();
        $count = $matrix->getWidth();
        $scale = max(1, intdiv($size, $count + 2 * $margin));
        $px = ($count + 2 * $margin) * $scale;

        $img = imagecreatetruecolor($px, $px);
        $white = imagecolorallocate($img, 255, 255, 255);
        $dark = imagecolorallocate($img, 0, 31, 56);
        imagefill($img, 0, 0, $white);
        for ($y = 0; $y < $count; $y++) {
            for ($x = 0; $x < $count; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $x0 = ($x + $margin) * $scale;
                    $y0 = ($y + $margin) * $scale;
                    imagefilledrectangle($img, $x0, $y0, $x0 + $scale - 1, $y0 + $scale - 1, $dark);
                }
            }
        }
        ob_start();
        imagepng($img, null, 9);

        return ob_get_clean();
    }

    public static function base64(string $text, int $size = 240): string
    {
        return base64_encode(static::make($text, $size));
    }
}
