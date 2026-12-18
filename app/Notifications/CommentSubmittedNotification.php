<?php

namespace App\Notifications;

use App\Models\PublicComment;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Notification;

/** Prévient les administrateurs (cloche du backoffice) qu'un commentaire attend sa validation. */
class CommentSubmittedNotification extends Notification
{
    public function __construct(public PublicComment $comment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Nouveau commentaire à valider')
            ->body($this->comment->author_name . ' · ' . $this->comment->typeLabel() . ' : ' . \Illuminate\Support\Str::limit($this->comment->contentTitle(), 60))
            ->icon('heroicon-o-chat-bubble-left-ellipsis')
            ->iconColor('warning')
            ->actions([
                Action::make('voir')->label('Modérer')
                    ->url(\App\Filament\Resources\PublicComments\PublicCommentResource::getUrl(panel: 'backoffice'))
                    ->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}
