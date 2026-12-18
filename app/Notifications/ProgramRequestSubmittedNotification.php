<?php

namespace App\Notifications;

use App\Models\ProgramRequest;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Notification;

/** Prévient les administrateurs (cloche du backoffice) qu'une filière a envoyé son programme. */
class ProgramRequestSubmittedNotification extends Notification
{
    public function __construct(public ProgramRequest $request)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Programme de cours reçu')
            ->body($this->request->title() . ($this->request->respondent_name ? ' · par ' . $this->request->respondent_name : ''))
            ->icon('heroicon-o-academic-cap')
            ->iconColor('warning')
            ->actions([
                Action::make('voir')->label('Vérifier')
                    ->url(\App\Filament\Resources\ProgramRequests\ProgramRequestResource::getUrl(panel: 'backoffice'))
                    ->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}
