<?php

namespace App\Filament\Resources\Publications;

use App\Filament\Resources\Publications\Pages\CreatePublication;
use App\Filament\Resources\Publications\Pages\EditPublication;
use App\Filament\Resources\Publications\Pages\ListPublications;
use App\Models\Publication;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    protected static string|UnitEnum|null $navigationGroup = 'Médiathèque';
    protected static ?int $navigationSort = 4;
    protected static ?string $modelLabel = 'Publication';
    protected static ?string $pluralModelLabel = 'Publications & revues';
    protected static ?string $recordTitleAttribute = 'title';

    /** Adresse de l'admin sans le mot « publication », bloqué dans les URL par l'hébergeur. */
    protected static ?string $slug = 'revues-scientifiques';

    /** Slug d'URL sans « publication » (mot bloqué dans les adresses par l'hébergeur). */
    public static function safeSlug(?string $value): string
    {
        return trim(preg_replace('/-+/', '-', str_replace('publication', 'pub', Str::slug(Str::limit((string) $value, 150, '')))), '-');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Publication')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', static::safeSlug($state)) : null)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug / URL')
                        ->required()
                        ->maxLength(191)
                        ->unique(Publication::class, 'slug', ignoreRecord: true)
                        ->notRegex('/publication/')
                        ->validationMessages(['not_regex' => 'Le slug ne doit pas contenir « publication » : l\'hébergeur bloque les adresses qui contiennent ce mot.']),
                    \App\Filament\Support\LookupField::select('type', 'publication_type')
                        ->label('Type')
                        
                        ->default('article')
                        ->required(),
                    Forms\Components\TextInput::make('author')
                        ->label('Auteur(s)')
                        ->placeholder('Ex : Mukendi, J. & Lufuluabo, A.')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\Select::make('department_id')
                        ->label('Filière / département')
                        ->relationship('department', 'name')
                        ->searchable()
                        ->preload(),
                    Forms\Components\DatePicker::make('published_at')
                        ->label('Date de parution')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->default(now())
                        ->required(),
                    Forms\Components\Textarea::make('description')
                        ->label('Résumé')
                        ->rows(6)
                        ->columnSpanFull(),
                    Forms\Components\TagsInput::make('keywords')
                        ->label('Mots-clés')
                        ->separator(',')
                        ->placeholder('Ajouter un mot-clé')
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Référence bibliographique')
                ->description('Renseignez ce qui s\'applique : la référence à citer est générée automatiquement sur le site.')
                ->schema([
                    Forms\Components\TextInput::make('journal')->label('Revue / éditeur / colloque')->maxLength(255)->columnSpanFull(),
                    Forms\Components\TextInput::make('volume')->label('Volume')->maxLength(50),
                    Forms\Components\TextInput::make('issue')->label('Numéro')->maxLength(50),
                    Forms\Components\TextInput::make('pages')->label('Pages')->placeholder('Ex : 45-67')->maxLength(50),
                    Forms\Components\TextInput::make('doi')->label('DOI')->placeholder('10.xxxx/xxxxx')->maxLength(255),
                    Forms\Components\TextInput::make('isbn')->label('ISBN / ISSN')->maxLength(40),
                ])->columns(3)
                ->collapsible(),

            Section::make('Document & visuel')
                ->schema([
                    Forms\Components\FileUpload::make('file')
                        ->label('Document (PDF)')
                        ->disk('public')
                        ->directory('medias/revues')
                        ->acceptedFileTypes(['application/pdf'])
                        ->storeFileNamesIn('file_name')
                        ->maxSize(102400)
                        ->downloadable()
                        ->required(fn (Get $get) => blank($get('external_url')))
                        ->validationMessages(['required' => 'Joignez le PDF ou indiquez un lien externe.'])
                        ->helperText('PDF, 50 Mo maximum. Lisible directement sur le site.'),
                    Forms\Components\TextInput::make('external_url')
                        ->label('Lien externe')
                        ->placeholder('https://… (site de la revue, dépôt…)')
                        ->url()
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('image')
                        ->label('Couverture')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('medias/revues/couvertures')
                        ->maxSize(4096)
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Publication sur le site')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('Statut')
                        ->options(Publication::statuses())
                        ->default('published')
                        ->required(),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Mettre en avant'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('')->disk('public')->width(44)->height(60),
                Tables\Columns\TextColumn::make('title')
                    ->label('Publication')
                    ->searchable(['title', 'author', 'journal'])
                    ->sortable()
                    ->wrap()
                    ->description(fn (Publication $record) => $record->author),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => \App\Models\LookupOption::label('publication_type', $state, $state)),
                Tables\Columns\TextColumn::make('published_at')->label('Parution')->date('Y')->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) { 'published' => 'success', 'archived' => 'danger', default => 'gray' })
                    ->formatStateUsing(fn (string $state) => Publication::statuses()[$state] ?? $state),
                Tables\Columns\TextColumn::make('views_count')->label('Vues')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('downloads_count')->label('Téléchargements')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \App\Filament\Support\LookupField::filter('type', 'publication_type')->label('Type'),
                Tables\Filters\SelectFilter::make('department_id')->label('Filière')->relationship('department', 'name'),
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(Publication::statuses()),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir sur le site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Publication $record) => route('media.publication', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Publication $record) => $record->status === 'published'),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPublications::route('/'),
            'create' => CreatePublication::route('/create'),
            'edit' => EditPublication::route('/{record}/edit'),
        ];
    }
}
