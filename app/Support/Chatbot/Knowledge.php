<?php

namespace App\Support\Chatbot;

use App\Models\Admission;
use App\Models\Communique;
use App\Models\Department;
use App\Models\Enterprise;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Connaissances du site transmises à l'assistant : coordonnées, filières et parcours,
 * FAQ, pages de l'université, événements et communiqués récents.
 * Mis en cache 1 h (une seule série de requêtes par heure, quel que soit le nombre de visiteurs).
 */
class Knowledge
{
    public static function text(): string
    {
        return Cache::remember('chatbot.knowledge', 3600, fn () => static::build());
    }

    public static function flush(): void
    {
        Cache::forget('chatbot.knowledge');
    }

    protected static function build(): string
    {
        $out = [];
        $clean = fn (?string $html, int $limit = 1200) => Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />', '</li>'], ' ', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), $limit, '…');

        // Coordonnées
        if ($e = Enterprise::current()) {
            $out[] = '## Coordonnées';
            $out[] = "Nom : {$e->name}" . ($e->slogan ? " — {$e->slogan}" : '');
            $e->address && $out[] = "Adresse : {$e->address}";
            $e->phones() && $out[] = 'Téléphone : ' . implode(' / ', $e->phones());
            $e->email && $out[] = "Email : {$e->email}";
            $out[] = 'Page Contact : ' . route('contact', [], false);
            foreach (['about' => 'Présentation', 'mission' => 'Mission', 'vision' => 'Vision'] as $field => $label) {
                if ($e->{$field}) {
                    $out[] = "{$label} : " . $clean($e->{$field}, 800);
                }
            }
        }

        // Admission
        $out[] = "\n## Admission et inscription";
        $out[] = 'Dossier de candidature en ligne : ' . route('admission', [], false) . ' (formulaire, pièces justificatives, paiement des frais par Mobile Money ou carte via FlexPay).';
        $out[] = 'Frais de dossier d\'inscription : ' . Admission::fee() . ' ' . Admission::feeCurrency() . '.';
        $out[] = 'Questions fréquentes : ' . route('faq', [], false);

        // Filières et parcours
        $departments = Department::where('status', true)->with(['faculty:id,name', 'programs' => fn ($q) => $q->where('status', true)->orderBy('sort')])->orderBy('sort')->orderBy('name')->get();
        if ($departments->isNotEmpty()) {
            $out[] = "\n## Filières (" . $departments->count() . ')';
            foreach ($departments as $d) {
                $out[] = "\n### {$d->name}" . ($d->faculty ? " (faculté : {$d->faculty->name})" : '');
                $out[] = 'Page : ' . route('filiere', $d->slug, false);
                $d->tagline && $out[] = $clean($d->tagline, 200);
                $d->description && $out[] = $clean($d->description, 500);
                $d->contact_email && $out[] = "Contact filière : {$d->contact_email}" . ($d->contact_phone ? ", {$d->contact_phone}" : '');
                foreach ($d->programs as $p) {
                    $line = "- Parcours {$p->name} : " . \App\Models\LookupOption::label('program_degree', $p->degree, (string) $p->degree);
                    $p->duration_years && $line .= ", {$p->duration_years} an(s)";
                    $p->credits && $line .= ", {$p->credits} crédits";
                    $p->summary && $line .= '. ' . $clean($p->summary, 300);
                    $p->admission_requirements && $line .= ' Conditions d\'admission : ' . $clean($p->admission_requirements, 300);
                    $p->careers && $line .= ' Débouchés : ' . $clean(is_array($p->careers) ? implode(', ', array_map(fn ($c) => is_array($c) ? implode(' ', $c) : $c, $p->careers)) : $p->careers, 250);
                    $out[] = $line;
                }
            }
        }

        // FAQ
        $faqs = Faq::where('status', true)->get(['question', 'answer']);
        if ($faqs->isNotEmpty()) {
            $out[] = "\n## Questions fréquentes";
            foreach ($faqs as $f) {
                $out[] = "Q : {$f->question}\nR : " . $clean($f->answer, 700);
            }
        }

        // Pages de l'université
        $pages = Page::active()->orderBy('menu_group')->orderBy('sort')->get(['title', 'slug', 'subtitle', 'sections']);
        if ($pages->isNotEmpty()) {
            $out[] = "\n## Pages du site";
            foreach ($pages as $page) {
                $texts = [];
                $sections = (array) $page->sections;
                array_walk_recursive($sections, function ($value, $key) use (&$texts) {
                    if (is_string($value) && ! in_array($key, ['type', 'image', 'background', 'style', 'columns', 'icon', 'image_position', 'video', 'url', 'link', 'document'], true) && ! preg_match('/^[a-z0-9_-]+(\.(jpg|png|webp|pdf))?$/i', $value)) {
                        $texts[] = $value;
                    }
                });
                $out[] = "\n### {$page->title} — " . route('page', $page->slug, false);
                $out[] = $clean(($page->subtitle ? $page->subtitle . ' ' : '') . implode(' ', $texts), 1500);
            }
        }

        // Événements à venir
        $events = Event::where('status', 'published')->whereDate('event_date', '>=', today())->orderBy('event_date')->limit(8)->get(['title', 'slug', 'event_date', 'event_start_time', 'location']);
        $out[] = "\n## Événements à venir";
        $out[] = $events->isEmpty() ? 'Aucun événement programmé pour le moment. Agenda : ' . route('events', [], false) : '';
        foreach ($events as $ev) {
            $out[] = '- ' . $ev->title . ' — ' . \Illuminate\Support\Carbon::parse($ev->event_date)->translatedFormat('j F Y')
                . ($ev->event_start_time ? ' à ' . substr((string) $ev->event_start_time, 0, 5) : '')
                . ($ev->location ? ", {$ev->location}" : '') . ' — ' . route('event-details', $ev->slug, false);
        }

        // Communiqués récents
        $communiques = Communique::where('status', 'published')->latest('published_at')->limit(6)->get(['title', 'slug', 'summary', 'published_at', 'created_at']);
        if ($communiques->isNotEmpty()) {
            $out[] = "\n## Communiqués récents";
            foreach ($communiques as $c) {
                $out[] = '- ' . ($c->published_at ?? $c->created_at)?->translatedFormat('j F Y') . " : {$c->title}" . ($c->summary ? ' — ' . $clean($c->summary, 200) : '') . ' — ' . route('communique-details', $c->slug, false);
            }
        }

        $out[] = "\nAutres liens : actualités " . route('blog', [], false) . ', galerie photos ' . route('media.photos', [], false) . ', plan du site ' . route('sitemap', [], false) . '.';

        return trim(implode("\n", array_filter($out, fn ($l) => $l !== '')));
    }
}
