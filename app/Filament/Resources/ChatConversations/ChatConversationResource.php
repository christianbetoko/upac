<?php

namespace App\Filament\Resources\ChatConversations;

use App\Filament\Resources\ChatConversations\Pages\ManageChatConversations;
use App\Models\ChatConversation;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

/** Conversations des visiteurs avec l'assistant : questions posées, mode, coût estimé. */
class ChatConversationResource extends Resource
{
    protected static ?string $model = ChatConversation::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|UnitEnum|null $navigationGroup = 'Informations & Paramètres du Site';

    protected static ?string $navigationLabel = 'Assistant (conversations)';

    protected static ?string $modelLabel = 'conversation';

    protected static ?string $pluralModelLabel = 'Conversations de l\'assistant';

    protected static ?int $navigationSort = 95;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('updated_at')->label('Dernier message')->since()->sortable()
                    ->description(fn (ChatConversation $r) => $r->updated_at?->format('d/m/Y H:i')),
                Tables\Columns\TextColumn::make('question')->label('Première question')
                    ->state(fn (ChatConversation $r) => $r->firstQuestion())->limit(90)->wrap()
                    ->searchable(query: fn ($query, string $search) => $query->where('messages', 'like', '%' . $search . '%')),
                Tables\Columns\TextColumn::make('message_count')->label('Questions')->badge()->sortable(),
                Tables\Columns\TextColumn::make('mode')->label('Mode')->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'ai' ? 'IA' : 'Simple')
                    ->color(fn (string $state) => $state === 'ai' ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('cost')->label('Coût estimé')
                    ->state(fn (ChatConversation $r) => $r->estimatedCost())
                    ->formatStateUsing(fn ($state) => $state > 0 ? '≈ ' . number_format($state, 3, ',', ' ') . ' $' : '—'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('mode')->label('Mode')->options(['ai' => 'IA', 'faq' => 'Simple']),
            ])
            ->recordAction('transcript')
            ->recordActions([
                Action::make('transcript')->label('Lire')->icon('heroicon-o-eye')
                    ->modalHeading(fn (ChatConversation $r) => 'Conversation du ' . $r->created_at?->format('d/m/Y à H:i'))
                    ->modalContent(fn (ChatConversation $r) => view('filament.chat-transcript', ['record' => $r]))
                    ->modalSubmitAction(false)->modalCancelActionLabel('Fermer'),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageChatConversations::route('/')];
    }
}
