<?php

namespace App\Http\Controllers;

use App\Support\SiteMap;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /** Sitemap pour les moteurs de recherche (mis en cache une heure). */
    public function xml()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach (SiteMap::urls() as [$loc, $lastmod, $priority]) {
                $out .= '  <url><loc>' . e($loc) . '</loc>'
                    . ($lastmod ? '<lastmod>' . $lastmod . '</lastmod>' : '')
                    . '<priority>' . $priority . '</priority></url>' . "\n";
            }

            return $out . '</urlset>' . "\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
