<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Traite la file d'attente (envois de la newsletter, etc.) toutes les 5 minutes.
// Pas plus souvent : l'hébergeur limite les connexions MySQL à 500 par heure, et chaque passage en ouvre.
// Sur l'hébergement, une seule tâche cron suffit : * * * * * php artisan schedule:run
\Illuminate\Support\Facades\Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyFiveMinutes()
    ->withoutOverlapping();

// Paiements FlexPay : revérifie les transactions en attente si le webhook n'est pas arrivé.
\Illuminate\Support\Facades\Schedule::command('payments:sync')
    ->everyFiveMinutes()
    ->withoutOverlapping();

// Audience du site : agrégats journaliers (conservés) et purge du détail de plus de 90 jours.
\Illuminate\Support\Facades\Schedule::command('visits:aggregate')
    ->dailyAt('01:15')
    ->withoutOverlapping();

// Conversations de l'assistant du site : suppression après 90 jours
\Illuminate\Support\Facades\Schedule::command('model:prune', ['--model' => [\App\Models\ChatConversation::class]])
    ->dailyAt('02:30')
    ->withoutOverlapping();
