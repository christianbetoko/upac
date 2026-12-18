<?php

namespace App\Filament\Resources\CompteBancaires;

use App\Filament\Resources\CompteBancaires\Pages\CreateCompteBancaire;
use App\Filament\Resources\CompteBancaires\Pages\EditCompteBancaire;
use App\Filament\Resources\CompteBancaires\Pages\ListCompteBancaires;
use BackedEnum;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\CompteBancaire;

class CompteBancaireResource extends Resource
{
    protected static ?string $model = CompteBancaire::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card'; // Icône idéale pour les comptes bancaires
    
    protected static string|\UnitEnum|null $navigationGroup = 'Finance';

    protected static ?string $pluralModelLabel = 'Comptes Bancaires';
    protected static ?string $modelLabel = 'Compte Bancaire';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informations du Compte Bancaire')
                ->description('Les comptes actifs sont affichés sur le site, dans le bloc « Comment payer » (Frais et bourses, Admission, Contact, suivi de dossier). Vérifiez chaque chiffre : une erreur enverrait des paiements au mauvais endroit.')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Banque')
                        ->placeholder('Ex: Rawbank, Equity BCDC, Ecobank...')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('number')
                        ->label('Numéro de compte')
                        ->placeholder('Ex: 00010-XXXXXXXXXXX-XX')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('holder')
                        ->label('Titulaire du compte')
                        ->placeholder('Université Panafricaine du Congo')
                        ->helperText('Laissez vide pour afficher « Université Panafricaine du Congo ».')
                        ->maxLength(160),

                    Forms\Components\Select::make('currency')
                        ->label('Devise')
                        ->options(CompteBancaire::CURRENCIES)
                        ->native(false),

                    Forms\Components\TextInput::make('swift')
                        ->label('Code SWIFT / BIC')
                        ->helperText('Utile aux étudiants qui paient depuis l\'étranger.')
                        ->maxLength(20),

                    Forms\Components\TextInput::make('iban')
                        ->label('IBAN')
                        ->placeholder('Ex: CD48 0510 0000 ...')
                        ->maxLength(40),

                    Forms\Components\TextInput::make('purpose')
                        ->label('Usage du compte')
                        ->placeholder('Ex: Frais d\'inscription et frais académiques')
                        ->maxLength(160),
                ])->columns(2),

            \App\Filament\Support\EnglishFields::section(['purpose' => ['Usage du compte (anglais)', 'text']]),

            Section::make('Statut & Disponibilité')
                ->schema([
                    Forms\Components\Toggle::make('status')
                        ->label('Afficher ce compte sur le site')
                        ->default(true)
                        ->required(),
                ])->columns(1),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Banque')
                    ->description(fn (CompteBancaire $r) => $r->purpose)
                    ->searchable()
                    ->sortable()
                    ->default('Non spécifié'),

                Tables\Columns\TextColumn::make('number')
                    ->label('Numéro de Compte')
                    ->searchable()
                    ->sortable()
                    ->copyable() // Permet de copier le numéro de compte en un clic
                    ->copyMessage('Numéro de compte copié !')
                    ->default('Non spécifié'),

                Tables\Columns\TextColumn::make('currency')
                    ->label('Devise')
                    ->badge(),

                Tables\Columns\IconColumn::make('status')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date d\'ajout')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Statut du compte')
                    ->trueLabel('Comptes actifs')
                    ->falseLabel('Comptes inactifs'),
            ]);
           
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompteBancaires::route('/'),
            'create' => CreateCompteBancaire::route('/create'),
            'edit' => EditCompteBancaire::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}