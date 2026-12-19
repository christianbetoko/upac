<?php

namespace App\Livewire;

use App\Mail\OrientationResultMail;
use App\Models\Department;
use App\Models\OrientationResult;
use App\Support\Locale;
use App\Support\OrientationQuiz;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Quiz d'orientation : le calcul se fait dans le navigateur (aucune requête pendant le quiz).
 * À la fin, le résultat est enregistré de façon anonyme (statistiques) et peut être envoyé par e-mail.
 */
#[Title('Quelle filière est faite pour moi ? - U.PA.C')]
class OrientationPage extends Component
{
    public function render()
    {
        return view('livewire.orientation-page', [
            // Questions et réponses traduites (fichier lang/en.json) sur la version anglaise
            'questions' => collect(OrientationQuiz::questions())->map(fn ($q) => [
                'q' => __($q['q']),
                'key' => $q['key'] ?? null,
                'multi' => $q['multi'] ?? 1,
                'options' => array_map(fn ($o) => ['label' => __($o[0]), 'points' => (object) $o[1]], $q['options']),
            ])->all(),
            'max' => OrientationQuiz::maxScores(),
            'departments' => static::departments(),
            'profiles' => collect(OrientationQuiz::profiles())->map(fn ($p) => [__($p[0]), __($p[1])])->all(),
            'levels' => collect(OrientationQuiz::LEVELS)->map(fn ($l) => __($l['label']))->all(),
            'texts' => [
                'multi' => __('Choisissez jusqu\'à :n réponses'),
                'next' => __('Question suivante'),
                'see' => __('Voir mon résultat'),
                'share' => __('J\'ai fait le quiz d\'orientation de l\'UPAC : :filiere est faite pour moi ! Et vous ?'),
                'shareTitle' => __('Quiz d\'orientation UPAC'),
                'mailError' => __('L\'envoi n\'a pas abouti. Vérifiez l\'adresse et réessayez.'),
            ],
        ]);
    }

    /** Filières actives, avec leurs liens (page de la filière, candidature présélectionnée). */
    public static function departments(): array
    {
        return Department::where('status', true)->get(['name', 'slug', 'tagline', 'image', 'translations'])
            ->mapWithKeys(fn ($d) => [$d->slug => [
                'name' => $d->tr('name'),
                'tagline' => $d->tr('tagline'),
                'url' => route('filiere', $d->slug),
                'apply' => route('admission', ['filiere' => $d->slug]),
                'image' => $d->image ? asset('storage/' . $d->image) : null,
            ]])->all();
    }

    /** Enregistre un quiz terminé (anonyme). Renvoie son numéro, utilisé pour l'envoi par e-mail. */
    public function record(array $answers): ?int
    {
        if (RateLimiter::tooManyAttempts('orientation-record:' . request()->ip(), 30)) {
            return null;
        }
        RateLimiter::hit('orientation-record:' . request()->ip(), 3600);

        $ranking = $this->ranking($answers);
        if ($ranking === []) {
            return null;
        }

        return OrientationResult::create([
            'top1' => $ranking[0]['slug'],
            'top2' => $ranking[1]['slug'] ?? null,
            'top3' => $ranking[2]['slug'] ?? null,
            'level' => $ranking[0]['level'],
            'works' => OrientationQuiz::works($answers),
            'locale' => Locale::current(),
            'answers' => OrientationQuiz::clean($answers),
        ])->id;
    }

    /** Envoie le résultat par e-mail. L'adresse n'est pas enregistrée. */
    public function sendResults(string $email, array $answers, ?int $resultId = null): array
    {
        $email = trim($email);
        if (Validator::make(['email' => $email], ['email' => 'required|email:rfc|max:190'])->fails()) {
            return ['ok' => false, 'message' => __('Cette adresse e-mail ne semble pas valide.')];
        }

        $key = 'orientation-mail:' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return ['ok' => false, 'message' => __('Trop d\'envois depuis cet appareil. Réessayez dans une heure.')];
        }
        RateLimiter::hit($key, 3600);

        $ranking = $this->ranking($answers);
        if ($ranking === []) {
            return ['ok' => false, 'message' => __('Terminez le quiz avant de demander votre résultat.')];
        }

        try {
            Mail::to($email)->send(new OrientationResultMail(
                array_slice($ranking, 0, 3),
                static::departments(),
                OrientationQuiz::works($answers),
            ));
        } catch (\Throwable $e) {
            Log::warning('Quiz d\'orientation : e-mail non envoyé.', ['error' => $e->getMessage()]);

            return ['ok' => false, 'message' => __('L\'envoi n\'a pas abouti. Réessayez dans quelques minutes.')];
        }

        if ($resultId) {
            OrientationResult::whereKey($resultId)->whereNull('emailed_at')->where('created_at', '>=', now()->subDay())->update(['emailed_at' => now()]);
        }

        return ['ok' => true, 'message' => __('C\'est envoyé ! Pensez à regarder dans vos courriers indésirables.')];
    }

    /** Classement calculé côté serveur, limité aux filières actives. */
    protected function ranking(array $answers): array
    {
        $active = static::departments();

        $ranking = array_values(array_filter(OrientationQuiz::score($answers), fn ($r) => isset($active[$r['slug']])));

        // Quiz non terminé (aucun point) : pas de résultat
        return ($ranking[0]['score'] ?? 0) > 0 ? $ranking : [];
    }
}
