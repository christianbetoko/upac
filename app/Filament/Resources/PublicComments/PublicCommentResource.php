<?php

namespace App\Filament\Resources\PublicComments;

use App\Filament\Resources\PublicComments\Pages\ManagePublicComments;
use App\Models\PublicComment;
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
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

/** Modération des commentaires des visiteurs : rien n'est publié sans validation. */
class PublicCommentResource extends Resource
{
    protected static ?string $model = PublicComment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    protected static string|UnitEnum|null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?string $navigationLabel = 'Commentaires';

    protected static ?string $modelLabel = 'commentaire';

    protected static ?string $pluralModelLabel = 'Commentaires des visiteurs';

    /** Adresse sans « public » : la configuration de l'hébergeur bloque les URL contenant « /public ». */
    protected static ?string $slug = 'commentaires';

    public static function getNavigationBadge(): ?string
    {
        $pending = PublicComment::where('status', 'pending')->count();

        return $pending ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('author_name')->label('Nom affiché')->required()->maxLength(100),
            Forms\Components\TextInput::make('author_email')->label('Email (jamais publié)')->email()->disabled()->dehydrated(false),
            Forms\Components\Textarea::make('content')->label('Commentaire')->required()->rows(5)->maxLength(2000)->columnSpanFull()
                ->helperText('Vous pouvez corriger une faute ou retirer un passage inapproprié avant de publier.'),
            Forms\Components\Select::make('status')->label('Statut')->options(PublicComment::STATUSES)->required()->native(false),
            Forms\Components\Textarea::make('admin_reply')->label('Réponse de l\'UPAC (facultatif, publiée sous le commentaire)')->rows(3)->maxLength(2000)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Reçu')->since()->sortable()
                    ->description(fn (PublicComment $r) => $r->created_at?->format('d/m/Y H:i')),
                Tables\Columns\TextColumn::make('author_name')->label('Auteur')->searchable()->weight('bold')
                    ->description(fn (PublicComment $r) => $r->author_email),
                Tables\Columns\TextColumn::make('content')->label('Commentaire')->limit(120)->wrap()->searchable(),
                Tables\Columns\TextColumn::make('contenu')->label('Sur')
                    ->state(fn (PublicComment $r) => \Illuminate\Support\Str::limit($r->contentTitle(), 45))
                    ->description(fn (PublicComment $r) => $r->typeLabel())
                    ->url(fn (PublicComment $r) => $r->contentUrl(), shouldOpenInNewTab: true),
                Tables\Columns\TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => PublicComment::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) { 'approved' => 'success', 'rejected' => 'danger', default => 'warning' }),
                Tables\Columns\IconColumn::make('admin_reply')->label('Réponse')->boolean()
                    ->state(fn (PublicComment $r) => filled($r->admin_reply)),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(PublicComment::STATUSES)->default('pending'),
                Tables\Filters\SelectFilter::make('commentable_type')->label('Type de contenu')
                    ->options(collect(PublicComment::TYPES)->mapWithKeys(fn ($t) => [$t[0] => $t[1]])->all()),
            ])
            ->recordActions([
                Action::make('approve')->label('Publier')->icon('heroicon-o-check')->color('success')
                    ->visible(fn (PublicComment $r) => $r->status !== 'approved')
                    ->action(fn (PublicComment $r) => $r->update(['status' => 'approved'])),
                Action::make('reject')->label('Refuser')->icon('heroicon-o-x-mark')->color('danger')
                    ->visible(fn (PublicComment $r) => $r->status !== 'rejected')
                    ->action(fn (PublicComment $r) => $r->update(['status' => 'rejected'])),
                EditAction::make()->label('Modifier / répondre'),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approveAll')->label('Publier la sélection')->icon('heroicon-o-check')->color('success')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'approved']))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('rejectAll')->label('Refuser la sélection')->icon('heroicon-o-x-mark')->color('danger')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'rejected']))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePublicComments::route('/')];
    }
}
