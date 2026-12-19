<?php

namespace App\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;

/** Accueil des comptes à rôles : leurs rôles et des raccourcis vers leurs rubriques (lecture seule signalée). */
class MyAccessWidget extends Widget
{
    protected static ?int $sort = 0;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.my-access';

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ! $user->isAdmin() && $user->roleKeys() !== [];
    }

    protected function getViewData(): array
    {
        $user = auth()->user();
        $links = collect(Filament::getCurrentPanel()?->getResources() ?? [])
            ->filter(fn (string $resource) => $resource::canAccess() && ! $resource::shouldSkipAuthorization())
            ->map(fn (string $resource) => [
                'label' => $resource::getNavigationLabel(),
                'icon' => $resource::getNavigationIcon() ?: 'heroicon-o-squares-2x2',
                'url' => $resource::getUrl(),
                'readonly' => ! $user->canManage($resource::getModel()),
            ])
            ->sortBy('label')
            ->values();

        return ['user' => $user, 'links' => $links];
    }
}
