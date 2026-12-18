<?php

namespace App\Filament\Resources\LookupOptions;

use App\Filament\Resources\LookupOptions\Pages\ManageLookupOptions;
use App\Models\LookupOption;
use App\Support\Lookups;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use UnitEnum;

/** Listes de référence : catégories, types, rôles, devises… utilisées dans les listes déroulantes du backoffice et sur le site. */
class LookupOptionResource extends Resource
{
    protected static ?string $model = LookupOption::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-queue-list';

    protected static string|UnitEnum|null $navigationGroup = 'Informations & Paramètres du Site';

    protected static ?string $navigationLabel = 'Listes de référence';

    protected static ?string $modelLabel = 'option';

    protected static ?string $pluralModelLabel = 'Listes de référence';

    protected static ?int $navigationSort = 90;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('list')
                ->label('Liste')
                ->options(fn (string $operation) => $operation === 'create'
                    ? collect(Lookups::options())->filter(fn ($label, $key) => Lookups::isExtensible($key))->all()
                    : Lookups::options())
                ->required()
                ->native(false)
                ->searchable()
                ->disabledOn('edit')
                ->live(),
            Forms\Components\TextInput::make('label')
                ->label('Libellé affiché')
                ->required()
                ->maxLength(120),
            Forms\Components\TextInput::make('value')
                ->label('Code interne')
                ->helperText('Créé automatiquement à partir du libellé. Il ne change jamais : les contenus y font référence.')
                ->disabled()
                ->dehydrated(false)
                ->visibleOn('edit'),
            Forms\Components\TextInput::make('icon')
                ->label('Icône (facultatif)')
                ->placeholder('ri-book-line')
                ->helperText('Nom d\'une icône Remix Icon, si l\'affichage en utilise une.')
                ->maxLength(60),
            Forms\Components\ColorPicker::make('color')
                ->label('Couleur (facultatif)'),
            Forms\Components\Toggle::make('is_active')
                ->label('Proposée dans les listes')
                ->helperText('Une option masquée reste affichée sur les contenus qui l\'utilisent déjà.')
                ->default(true)
                ->disabled(fn (?LookupOption $record) => (bool) $record?->is_system),
            \App\Filament\Support\EnglishFields::section(['label' => ['Libellé (anglais)', 'text']])->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultGroup(Group::make('list')->label('Liste')->getTitleFromRecordUsing(fn (LookupOption $r) => Lookups::label($r->list))->collapsible())
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated([50, 100, 'all'])
            ->defaultPaginationPageOption(100)
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('Libellé')->searchable()->weight('bold')
                    ->description(fn (LookupOption $r) => $r->is_system ? 'Valeur utilisée par le site : non supprimable' : null),
                Tables\Columns\TextColumn::make('value')->label('Code')->fontFamily(\Filament\Support\Enums\FontFamily::Mono)->size('sm')->color('gray')->toggleable(),
                Tables\Columns\ColorColumn::make('color')->label('Couleur')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('usage')->label('Utilisée par')
                    ->state(fn (LookupOption $r) => $r->usageCount())
                    ->formatStateUsing(fn ($state) => $state ? $state . ' contenu' . ($state > 1 ? 's' : '') : '—')
                    ->badge()->color(fn ($state) => $state ? 'info' : 'gray'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Proposée')
                    ->disabled(fn (LookupOption $r) => $r->is_system),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('list')->label('Liste')->options(Lookups::options()),
                Tables\Filters\TernaryFilter::make('is_active')->label('Proposée'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (LookupOption $r) => ! $r->is_system)
                    ->before(function (LookupOption $record, DeleteAction $action) {
                        if (($n = $record->usageCount()) > 0) {
                            Notification::make()
                                ->title('Suppression impossible')
                                ->body("« {$record->label} » est utilisée par {$n} contenu" . ($n > 1 ? 's' : '') . '. Masquez-la plutôt : elle ne sera plus proposée.')
                                ->warning()->send();
                            $action->cancel();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLookupOptions::route('/'),
        ];
    }
}
