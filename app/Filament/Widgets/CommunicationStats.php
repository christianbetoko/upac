<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Communiques\CommuniqueResource;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\PublicComments\PublicCommentResource;
use App\Models\Communique;
use App\Models\Event;
use App\Models\Post;
use App\Models\PublicComment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Tableau de bord du rôle « Communication » : ce qu'il publie et les commentaires à modérer. */
class CommunicationStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = '60s';

    protected int | array | null $columns = ['md' => 2, 'xl' => 4];

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ! $user->isAdmin() && $user->hasRole('communication');
    }

    protected function getHeading(): ?string
    {
        return 'Communication';
    }

    protected function getStats(): array
    {
        $pending = PublicComment::where('status', 'pending')->count();
        $monthStart = now()->startOfMonth();

        return [
            Stat::make('Commentaires à modérer', $pending)
                ->description($pending ? 'En attente de votre validation' : 'Rien en attente')
                ->color($pending ? 'warning' : 'success')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->url(PublicCommentResource::getUrl()),
            Stat::make('Actualités publiées', Post::published()->count())
                ->description(Post::where('created_at', '>=', $monthStart)->count() . ' ce mois-ci')
                ->icon('heroicon-o-newspaper')
                ->url(PostResource::getUrl()),
            Stat::make('Événements à venir', Event::published()->whereDate('event_date', '>=', today())->count())
                ->description(Event::published()->count() . ' publiés au total')
                ->icon('heroicon-o-calendar-days')
                ->url(EventResource::getUrl()),
            Stat::make('Communiqués officiels', Communique::published()->count())
                ->description(Communique::where('created_at', '>=', $monthStart)->count() . ' ce mois-ci')
                ->icon('heroicon-o-megaphone')
                ->url(CommuniqueResource::getUrl()),
        ];
    }
}
