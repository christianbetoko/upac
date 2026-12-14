<?php

namespace App\Filament\Resources\NewsletterSubscribers;

use App\Filament\Resources\NewsletterSubscribers\Pages\ManageNewsletterSubscribers;
use App\Models\NewsletterSubscriber;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use UnitEnum;

class NewsletterSubscriberResource extends Resource
{
    protected static ?string $model = NewsletterSubscriber::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $pluralModelLabel = 'Abonnés newsletter';
    protected static ?string $modelLabel = 'Abonné';
    protected static string | UnitEnum | null $navigationGroup = 'Newsletter';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'email';

    public static function getNavigationBadge(): ?string
    {
        $count = NewsletterSubscriber::confirmed()->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Abonnés confirmés';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('email')
                ->label('Adresse email')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('name')
                ->label('Nom (facultatif)')
                ->maxLength(255),
            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options(NewsletterSubscriber::STATUSES)
                ->default('confirmed')
                ->helperText('Ajout manuel : ne choisissez « Abonné » que si la personne a donné son accord.')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(['email', 'name'])
                    ->sortable()
                    ->copyable()
                    ->description(fn (NewsletterSubscriber $record) => $record->name),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'confirmed' => 'success',
                        'unsubscribed' => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state) => NewsletterSubscriber::STATUSES[$state] ?? $state),
                Tables\Columns\TextColumn::make('source')
                    ->label('Inscrit depuis')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'footer' => 'Pied de page',
                        'blog' => 'Page Actualités',
                        'admin' => 'Administration',
                        default => $state ?: '—',
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('confirmed_at')
                    ->label('Confirmé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options(NewsletterSubscriber::STATUSES),
            ])
            ->recordActions([
                Action::make('unsubscribe')
                    ->label('Désinscrire')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (NewsletterSubscriber $record) => $record->status !== 'unsubscribed')
                    ->action(fn (NewsletterSubscriber $record) => $record->unsubscribe()),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('unsubscribe')
                        ->label('Désinscrire la sélection')
                        ->icon('heroicon-o-no-symbol')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->unsubscribe()),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageNewsletterSubscribers::route('/'),
        ];
    }
}
