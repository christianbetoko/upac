<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Support\Facades\Storage;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\BackofficeRoles;
#[Fillable(['name', 'email', 'password', 'avatar_url', 'roles'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Sécurité : seuls les super-administrateurs et les comptes ayant au moins un rôle ouvrent le backoffice. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() || $this->roleKeys() !== [];
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /** Rôles valides du compte (voir App\Support\BackofficeRoles). */
    public function roleKeys(): array
    {
        return BackofficeRoles::clean($this->roles);
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->roleKeys(), true);
    }

    /** Ce compte peut-il modifier ce modèle (classe ou instance) dans le backoffice ? */
    public function canManage(string|object $model): bool
    {
        return $this->isAdmin() || BackofficeRoles::canManage($this->roleKeys(), is_object($model) ? $model::class : $model);
    }

    /** Ce compte peut-il au moins consulter ce modèle ? */
    public function canRead(string|object $model): bool
    {
        return $this->isAdmin() || BackofficeRoles::canRead($this->roleKeys(), is_object($model) ? $model::class : $model);
    }

    /** Libellés des rôles, pour l'affichage. */
    public function roleLabels(): array
    {
        return $this->isAdmin() ? ['Super-administrateur'] : array_map([BackofficeRoles::class, 'label'], $this->roleKeys());
    }

    /** Comptes à prévenir pour un rôle : super-administrateurs + titulaires du rôle. */
    public static function forRole(string $role)
    {
        return static::where('is_admin', true)->orWhereJsonContains('roles', $role)->get();
    }

// Cette méthode permet à Filament d'afficher ta photo dans la topbar
   public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url ? Storage::url($this->avatar_url) : null;
    }
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'roles' => 'array',
        ];
    }

    public function campusLifePhotos(): HasMany
    {
        return $this->hasMany(CampusLifePhoto::class, 'user_id');
    }
}
