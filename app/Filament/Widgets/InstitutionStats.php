<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Admissions\AdmissionResource;
use App\Filament\Resources\Communiques\CommuniqueResource;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\MediaAlbums\MediaAlbumResource;
use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Admission;
use App\Models\Communique;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\MediaAlbum;
use App\Models\MediaVideo;
use App\Models\NewsletterSubscriber;
use App\Models\Podcast;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Throwable;

/** Activité de l'université : admissions, événements, newsletter et contenus publiés. */
class InstitutionStats extends StatsOverviewWidget
{
    /** Vue d'ensemble de l'université : super-administrateurs seulement. */
    public static function canView(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected static ?int $sort = 10;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected int | array | null $columns = ['md' => 3, 'xl' => 3];

    protected function getHeading(): ?string
    {
        return 'Activité de l\'université';
    }

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();

        // Admissions
        $admissions = Admission::count();
        $pending = Admission::where('status', 'pending')->count();
        $admissionsMonth = Admission::where('created_at', '>=', $monthStart)->count();
        $admissionTrend = $this->dailyCounts(Admission::query(), 14);

        // Événements à venir et inscriptions confirmées
        $upcoming = Event::published()->upcoming()->count();
        $registrations = EventParticipant::confirmed()
            ->whereHas('event', fn ($q) => $q->upcoming())->count();
        $registrationsMonth = EventParticipant::confirmed()->where('created_at', '>=', $monthStart)->count();

        // Newsletter (lecture seule)
        $subscribers = NewsletterSubscriber::confirmed()->count();
        $subscribersMonth = NewsletterSubscriber::confirmed()->where('confirmed_at', '>=', $monthStart)->count();
        $subscribersPending = NewsletterSubscriber::where('status', 'pending')->count();

        // Contenus publiés
        $posts = Post::published()->count();
        $postsMonth = Post::published()->where('published_at', '>=', $monthStart)->count();
        $communiques = Communique::published()->count();
        $communiquesMonth = Communique::published()->where('published_at', '>=', $monthStart->toDateString())->count();
        $albums = MediaAlbum::where('status', 'published')->count();
        $videos = MediaVideo::where('status', 'published')->count();
        $podcasts = Podcast::where('status', 'published')->count();

        return [
            Stat::make('Dossiers d\'admission', $this->n($admissions))
                ->description($pending . ' en attente de traitement · ' . $admissionsMonth . ' ce mois')
                ->descriptionIcon($pending ? 'heroicon-m-inbox-arrow-down' : 'heroicon-m-check-circle')
                ->chart($admissionTrend)
                ->color($pending ? 'warning' : 'success')
                ->icon('heroicon-o-academic-cap')
                ->url($this->url(AdmissionResource::class)),
            Stat::make('Inscriptions aux événements', $this->n($registrations))
                ->description($upcoming . ' événement' . ($upcoming > 1 ? 's' : '') . ' à venir · ' . $registrationsMonth . ' inscription' . ($registrationsMonth > 1 ? 's' : '') . ' ce mois')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->chart($this->dailyCounts(EventParticipant::query(), 14))
                ->color('info')
                ->icon('heroicon-o-ticket')
                ->url($this->url(EventResource::class)),
            Stat::make('Abonnés à la newsletter', $this->n($subscribers))
                ->description('+' . $subscribersMonth . ' ce mois' . ($subscribersPending ? ' · ' . $subscribersPending . ' en attente de confirmation' : ''))
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success')
                ->icon('heroicon-o-newspaper')
                ->url($this->url(NewsletterSubscriberResource::class)),
            Stat::make('Articles publiés', $this->n($posts))
                ->description($postsMonth . ' publié' . ($postsMonth > 1 ? 's' : '') . ' ce mois')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('primary')
                ->icon('heroicon-o-document-text')
                ->url($this->url(PostResource::class)),
            Stat::make('Communiqués publiés', $this->n($communiques))
                ->description($communiquesMonth . ' ce mois')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('primary')
                ->icon('heroicon-o-megaphone')
                ->url($this->url(CommuniqueResource::class)),
            Stat::make('Médias publiés', $this->n($albums + $videos + $podcasts))
                ->description($albums . ' album' . ($albums > 1 ? 's' : '') . ' · ' . $videos . ' vidéo' . ($videos > 1 ? 's' : '') . ' · ' . $podcasts . ' podcast' . ($podcasts > 1 ? 's' : ''))
                ->descriptionIcon('heroicon-m-photo')
                ->color('gray')
                ->icon('heroicon-o-film')
                ->url($this->url(MediaAlbumResource::class)),
        ];
    }

    /** Nombre de créations par jour sur N jours (mini-graphe), en une seule requête. */
    protected function dailyCounts($query, int $days): array
    {
        $from = now()->subDays($days - 1)->startOfDay();
        $counts = $query->where('created_at', '>=', $from)->pluck('created_at')
            ->countBy(fn ($d) => $d->toDateString());

        return collect(range($days - 1, 0))->map(fn ($ago) => $counts[now()->subDays($ago)->toDateString()] ?? 0)->all();
    }

    protected function url(string $resource): ?string
    {
        try {
            return $resource::canViewAny() ? $resource::getUrl() : null;
        } catch (Throwable) {
            return null;
        }
    }

    protected function n(int $value): string
    {
        return number_format($value, 0, ',', ' ');
    }
}
