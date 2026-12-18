<?php

namespace App\Filament\Resources\JobOffers;

use App\Filament\Resources\JobOffers\Pages\CreateJobOffer;
use App\Filament\Resources\JobOffers\Pages\EditJobOffer;
use App\Filament\Resources\JobOffers\Pages\ListJobOffers;
use App\Filament\Support\LookupField;
use App\Models\JobOffer;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

/** Rubrique Carrières : stages, emplois et recrutements publiés sur /carrieres. */
class JobOfferResource extends Resource
{
    protected static ?string $model = JobOffer::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static string|UnitEnum|null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?string $navigationLabel = 'Carrières (offres)';

    protected static ?string $modelLabel = 'offre';

    protected static ?string $pluralModelLabel = 'Offres de stages et d\'emplois';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('L\'offre')->columns(2)->schema([
                Forms\Components\TextInput::make('title')->label('Intitulé')->required()->maxLength(160)->columnSpanFull(),
                LookupField::select('type', 'job_type')->label('Type')->required(),
                Forms\Components\TextInput::make('organization')->label('Employeur / structure')->placeholder('Université Panafricaine du Congo')->maxLength(160),
                Forms\Components\TextInput::make('location')->label('Lieu')->placeholder('Kinshasa')->maxLength(120),
                Forms\Components\TextInput::make('contract')->label('Contrat / durée')->placeholder('Stage de 3 mois, CDI…')->maxLength(120),
                Forms\Components\Select::make('department_id')->label('Filière concernée (facultatif)')
                    ->relationship('department', 'name')->searchable()->preload(),
                Forms\Components\DatePicker::make('deadline')->label('Date limite de candidature')->native(false)->displayFormat('d/m/Y'),
                Forms\Components\Textarea::make('summary')->label('Résumé (liste des offres)')->rows(2)->maxLength(300)->columnSpanFull(),
            ]),
            Section::make('Description')->schema([
                Forms\Components\RichEditor::make('description')->label('Missions et description'),
                Forms\Components\RichEditor::make('requirements')->label('Profil recherché'),
            ]),
            Section::make('Candidater')->columns(2)->schema([
                Forms\Components\Textarea::make('how_to_apply')->label('Comment postuler')->rows(3)->columnSpanFull(),
                Forms\Components\TextInput::make('apply_url')->label('Lien pour postuler')->url()->maxLength(255),
                Forms\Components\TextInput::make('apply_email')->label('Email de candidature')->email()->maxLength(160),
            ]),
            Section::make('Publication')->columns(2)->schema([
                Forms\Components\Toggle::make('status')->label('Publiée sur le site')->default(true),
                Forms\Components\DateTimePicker::make('published_at')->label('Date de publication')->native(false)->displayFormat('d/m/Y H:i'),
            ]),
            \App\Filament\Support\EnglishFields::section(['title' => ['Intitulé (anglais)', 'text'], 'summary' => ['Résumé (anglais)', 'textarea'], 'description' => ['Description (anglais)', 'rich'], 'requirements' => ['Profil recherché (anglais)', 'rich'], 'how_to_apply' => ['Comment postuler (anglais)', 'textarea']])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Intitulé')->searchable()->weight('bold')->wrap()
                    ->description(fn (JobOffer $r) => $r->organization),
                Tables\Columns\TextColumn::make('type')->label('Type')->badge()
                    ->formatStateUsing(fn (JobOffer $r) => $r->typeLabel()),
                Tables\Columns\TextColumn::make('deadline')->label('Date limite')->date('d/m/Y')->sortable()
                    ->color(fn (JobOffer $r) => $r->isClosed() ? 'danger' : null)
                    ->description(fn (JobOffer $r) => $r->isClosed() ? 'Clôturée' : null),
                Tables\Columns\TextColumn::make('views_count')->label('Vues')->sortable(),
                Tables\Columns\ToggleColumn::make('status')->label('Publiée'),
            ])
            ->filters([
                LookupField::filter('type', 'job_type')->label('Type'),
            ])
            ->recordActions([
                Action::make('voir')->label('Voir')->icon('heroicon-o-eye')->color('gray')
                    ->url(fn (JobOffer $r) => route('careers.show', $r->slug), shouldOpenInNewTab: true)
                    ->visible(fn (JobOffer $r) => $r->status),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobOffers::route('/'),
            'create' => CreateJobOffer::route('/create'),
            'edit' => EditJobOffer::route('/{record}/edit'),
        ];
    }
}
