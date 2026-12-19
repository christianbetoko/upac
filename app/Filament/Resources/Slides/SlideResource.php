<?php

namespace App\Filament\Resources\Slides;

use App\Filament\Resources\Slides\Pages\CreateSlide;
use App\Filament\Resources\Slides\Pages\EditSlide;
use App\Filament\Resources\Slides\Pages\ListSlides;
use App\Filament\Support\EnglishFields;
use App\Models\Slide;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

/** Diapositives du diaporama de la page d'accueil. */
class SlideResource extends Resource
{
    protected static ?string $model = Slide::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?string $pluralModelLabel = 'Sliders / Bannières';

    protected static ?string $modelLabel = 'Slide';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Textes du slide')
                ->description('Affichés sur la photo, à gauche. Le bouton « Candidater maintenant » est toujours présent.')
                ->schema([
                    Forms\Components\TextInput::make('kicker')
                        ->label('Accroche (petit texte au-dessus du titre)')
                        ->placeholder('Ex. : Pionnière du système LMD en RDC')
                        ->maxLength(120),
                    Forms\Components\TextInput::make('name')
                        ->label('Titre du slide')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('description')
                        ->label('Texte')
                        ->helperText('Une ou deux phrases. Laissez vide pour une photo plus dégagée.')
                        ->rows(3)
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('button_label')
                        ->label('Texte du second bouton')
                        ->placeholder('Découvrir')
                        ->maxLength(60),
                    Forms\Components\TextInput::make('link')
                        ->label('Lien du second bouton')
                        ->helperText('Adresse complète (https://…) ou page du site (/contact, #formations).')
                        ->maxLength(255),
                ])->columns(2),

            Section::make('Photo & affichage')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->label('Photo du slide')
                        ->helperText('Format paysage, au moins 1920 × 1080 px. Le sujet principal de préférence à droite : le texte occupe la gauche.')
                        ->image()
                        ->disk('public')
                        ->directory('slides')
                        ->imageEditor()
                        ->imageEditorAspectRatios(['16:9', '21:9'])
                        ->maxSize(4096)
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\Select::make('image_position')
                        ->label('Partie de la photo à garder visible')
                        ->helperText('Utile quand la photo est rognée (écrans étroits, téléphones).')
                        ->options(Slide::POSITIONS)
                        ->default('center')
                        ->required()
                        ->native(false),
                    Forms\Components\TextInput::make('sort')
                        ->label('Ordre d\'affichage')
                        ->numeric()
                        ->default(0)
                        ->helperText('Le plus petit en premier. Vous pouvez aussi glisser les lignes dans la liste.'),
                    Forms\Components\Toggle::make('status')
                        ->label('Afficher sur le site')
                        ->default(true),
                ])->columns(2),

            EnglishFields::section([
                'kicker' => ['Accroche (EN)'],
                'name' => ['Titre (EN)'],
                'description' => ['Texte (EN)', 'textarea'],
                'button_label' => ['Texte du second bouton (EN)'],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Photo')
                    ->disk('public')
                    ->imageWidth(120)
                    ->imageHeight(68),
                Tables\Columns\TextColumn::make('name')
                    ->label('Titre')
                    ->description(fn (Slide $record) => $record->kicker)
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('link')
                    ->label('Lien')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Affiché'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([1 => 'Affiché', 0 => 'Masqué']),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSlides::route('/'),
            'create' => CreateSlide::route('/create'),
            'edit' => EditSlide::route('/{record}/edit'),
        ];
    }
}
