<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use App\Support\BackofficeRoles;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use UnitEnum;

/**
 * Comptes du backoffice (super-administrateurs seulement).
 * Un compte est soit super-administrateur (tout), soit titulaire d'un ou plusieurs rôles (App\Support\BackofficeRoles).
 */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|UnitEnum|null $navigationGroup = 'Informations & Paramètres du Site';

    protected static ?string $navigationLabel = 'Comptes du backoffice';

    protected static ?string $modelLabel = 'compte';

    protected static ?string $pluralModelLabel = 'Comptes du backoffice';

    public static function form(Schema $schema): Schema
    {
        $isSelf = fn (?User $record) => (bool) $record?->is(auth()->user());

        return $schema->components([
            Forms\Components\TextInput::make('name')->label('Nom complet')->required()->maxLength(255),
            Forms\Components\TextInput::make('email')->label('Email de connexion')->email()->required()->maxLength(255)
                ->unique(ignoreRecord: true),
            Forms\Components\Toggle::make('is_admin')
                ->label('Super-administrateur (accès à tout le backoffice, y compris les comptes)')
                ->helperText('À réserver à 2 personnes au plus.')
                ->live()
                // On ne peut pas retirer ses propres droits de super-administrateur
                ->disabled($isSelf),
            Forms\Components\CheckboxList::make('roles')
                ->label('Rôles')
                ->options(BackofficeRoles::options())
                ->descriptions(BackofficeRoles::descriptions())
                ->columns(2)
                ->hidden(fn (Get $get) => (bool) $get('is_admin'))
                ->required(fn (Get $get) => ! $get('is_admin'))
                ->validationMessages(['required' => 'Cochez au moins un rôle, ou faites de ce compte un super-administrateur.']),
            Forms\Components\TextInput::make('password')
                ->label('Mot de passe')
                ->password()
                ->revealable()
                ->minLength(10)
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->dehydrateStateUsing(fn (string $state) => Hash::make($state))
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Laisser vide pour garder le mot de passe actuel.' : '10 caractères minimum. Communiquez-le en main propre, pas par email.'),
        ])->columns(1);
    }

    /** Enregistre le compte : is_admin n'est jamais assignable en masse, il est posé explicitement ici. */
    public static function saveAccount(User $user, array $data): User
    {
        $isSelf = $user->exists && $user->is(auth()->user());
        $admin = $isSelf ? true : (bool) ($data['is_admin'] ?? false);
        unset($data['is_admin']);
        $data['roles'] = $admin ? null : BackofficeRoles::clean($data['roles'] ?? []);

        $user->fill($data);
        $user->forceFill(['is_admin' => $admin])->save();

        return $user;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('role_labels')
                    ->label('Rôles')
                    ->badge()
                    ->state(fn (User $record) => $record->roleLabels() ?: ['Aucun accès'])
                    ->color(fn (User $record, string $state) => $record->isAdmin() ? 'warning'
                        : (collect(BackofficeRoles::ROLES)->firstWhere('label', $state)['color'] ?? 'gray')),
                Tables\Columns\TextColumn::make('created_at')->label('Créé le')->dateTime('d/m/Y')->sortable(),
            ])
            ->defaultSort('name')
            ->recordActions([
                Actions\EditAction::make()->using(fn (User $record, array $data) => static::saveAccount($record, $data)),
                Actions\DeleteAction::make()->hidden(fn (User $record) => $record->is(auth()->user())),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
