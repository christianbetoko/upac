<?php

namespace App\Livewire;

use App\Models\CategoryFaq;
use App\Models\Enterprise;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Foire aux questions - U.PA.C')]
class FaqPage extends Component
{
    public function render()
    {
        // Thèmes actifs avec uniquement leurs questions actives ; la recherche et les filtres
        // se font côté navigateur (Alpine.js), sans aller-retour serveur.
        $categories = CategoryFaq::where('status', true)
            ->with(['faqs' => fn ($query) => $query->where('status', true)->orderBy('id')])
            ->orderBy('id')
            ->get()
            ->filter(fn ($category) => $category->faqs->isNotEmpty())
            ->values();

        $total = $categories->sum(fn ($category) => $category->faqs->count());
        $enterprise = Enterprise::current();

        // Texte brut des réponses : recherche plein texte et données structurées pour Google
        $plain = fn (?string $html) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $search = fn (string $text) => Str::lower(Str::ascii($text));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $categories->flatMap->faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq->tr('question'),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $plain($faq->tr('answer'))],
            ])->values(),
        ];

        return view('livewire.faq-page', compact('categories', 'total', 'enterprise', 'plain', 'search', 'schema'));
    }
}
