<?php

namespace App\Filament\Resources\ChatConversations\Pages;

use App\Filament\Resources\ChatConversations\ChatConversationResource;
use App\Models\ChatConversation;
use App\Support\Chatbot\Assistant;
use Filament\Resources\Pages\ManageRecords;

class ManageChatConversations extends ManageRecords
{
    protected static string $resource = ChatConversationResource::class;

    public function getSubheading(): ?string
    {
        $month = ChatConversation::where('created_at', '>=', now()->startOfMonth())->get();
        $cost = $month->sum(fn (ChatConversation $c) => $c->estimatedCost());

        return Assistant::name() . ' fonctionne en mode ' . (Assistant::aiAvailable() ? 'IA (' . config('services.chatbot.model') . ')' : 'simple (FAQ, filières, pages : ajoutez une clé ANTHROPIC_API_KEY pour le mode IA)')
            . '. Ce mois-ci : ' . $month->count() . ' conversation(s), ' . $month->sum('message_count') . ' question(s)'
            . ($cost > 0 ? ', coût estimé ≈ ' . number_format($cost, 2, ',', ' ') . ' $' : '')
            . '. Les conversations sont supprimées après 90 jours. Une question sans bonne réponse ? Ajoutez-la à la FAQ.';
    }
}
