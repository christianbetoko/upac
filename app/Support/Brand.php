<?php

namespace App\Support;

use App\Models\Enterprise;

/** Identité visuelle commune des emails et des PDF : logo allégé et coordonnées de l'université. */
class Brand
{
    protected static ?Enterprise $enterprise = null;

    protected static bool $loaded = false;

    public static function enterprise(): ?Enterprise
    {
        if (! static::$loaded) {
            static::$loaded = true;
            try {
                static::$enterprise = Enterprise::first();
            } catch (\Throwable $e) {
                static::$enterprise = null;
            }
        }

        return static::$enterprise;
    }

    public static function name(): string
    {
        $name = (string) static::enterprise()?->name;

        // Le nom enregistré est parfois le sigle (« UPAC ») : on affiche alors le nom complet
        return mb_strlen($name) > 12 ? $name : 'Université Panafricaine du Congo';
    }

    public static function address(): ?string
    {
        return static::enterprise()?->address;
    }

    public static function email(): ?string
    {
        return static::enterprise()?->email;
    }

    public static function phone(): ?string
    {
        return static::enterprise()?->phones()[0] ?? null;
    }

    public static function slogan(): string
    {
        // Même devise que sur le site (écran de chargement, en-tête)
        return 'Élitisme · Innovation · Épanouissement';
    }

    public static function website(): string
    {
        $url = config('app.canonical_url') ?: config('app.url');

        return rtrim((string) $url, '/');
    }

    public static function websiteLabel(): string
    {
        return preg_replace('#^https?://(www\.)?#', '', static::website());
    }

    /** Logo PNG réduit (léger pour les pièces jointes et les emails), mis en cache. */
    public static function logoPng(int $width = 160): ?string
    {
        $path = public_path('assets/images/logo.png');
        if (! is_file($path)) {
            return null;
        }

        // Mis en cache en base64 : le cache en base de données n'accepte pas le binaire
        $b64 = cache()->rememberForever('brand-logo-b64:' . $width . ':' . filemtime($path), function () use ($path, $width) {
            if (! function_exists('imagecreatefrompng') || ! ($src = @imagecreatefrompng($path))) {
                return base64_encode(file_get_contents($path));
            }
            $w = imagesx($src);
            $h = imagesy($src);
            $nh = (int) round($h * $width / $w);
            $dst = imagecreatetruecolor($width, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $nh, $w, $h);
            ob_start();
            imagepng($dst, null, 9);

            return base64_encode(ob_get_clean());
        });

        return base64_decode($b64);
    }

    public static function logoDataUri(int $width = 160): ?string
    {
        $png = static::logoPng($width);

        return $png ? 'data:image/png;base64,' . base64_encode($png) : null;
    }
}
