<?php

namespace App\Models;

use App\Support\Lookups;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/** Une option d'une liste de référence (catégorie, type, rôle, devise…), gérée dans le backoffice. */
class LookupOption extends Model
{
    use \App\Models\Concerns\HasTranslations;

    protected const CACHE_KEY = 'lookup_options:v1';

    /** Mémoire de la requête en cours (évite de relire le cache à chaque appel). */
    protected static ?array $memo = null;

    protected $fillable = ['list', 'value', 'label', 'color', 'icon', 'sort', 'is_active', 'is_system'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'sort' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (LookupOption $option) {
            $option->value = filled($option->value) ? $option->value : static::uniqueValue($option->list, $option->label);
            $option->sort = $option->sort ?: (int) static::where('list', $option->list)->max('sort') + 1;
        });

        // La valeur est la clé enregistrée dans les contenus : elle ne change jamais après création.
        static::updating(function (LookupOption $option) {
            if ($option->isDirty('value')) {
                $option->value = $option->getOriginal('value');
            }
            if ($option->is_system && $option->isDirty('is_active') && ! $option->is_active) {
                $option->is_active = true;
            }
        });

        static::deleting(fn (LookupOption $option) => ! $option->is_system && $option->usageCount() === 0);

        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }

    public static function flush(): void
    {
        static::$memo = null;
        Cache::forget(self::CACHE_KEY);
    }

    /** Toutes les options, groupées par liste et triées (lecture en cache). */
    public static function grouped(): array
    {
        return static::$memo ??= Cache::rememberForever(self::CACHE_KEY, function () {
            try {
                return static::query()->orderBy('sort')->orderBy('label')
                    ->get(['list', 'value', 'label', 'color', 'icon', 'is_active', 'translations'])
                    ->groupBy('list')
                    ->map(fn ($items) => $items->map(fn ($o) => $o->only(['value', 'label', 'color', 'icon', 'is_active']) + ['label_en' => data_get($o->translations, 'en.label')])->values()->all())
                    ->all();
            } catch (\Throwable) {
                return []; // table pas encore migrée
            }
        });
    }

    /**
     * Options actives d'une liste [valeur => libellé].
     * $keep : valeur(s) à garder même si elles sont masquées (contenu existant en cours d'édition).
     */
    public static function options(string $list, string|array|null $keep = null): array
    {
        $keep = array_filter((array) $keep, 'filled');

        return collect(static::grouped()[$list] ?? [])
            ->filter(fn ($o) => $o['is_active'] || in_array($o['value'], $keep, true))
            ->mapWithKeys(fn ($o) => [$o['value'] => static::localized($o)])
            ->all();
    }

    /** Libellé d'une valeur (y compris d'une option masquée). */
    public static function label(string $list, ?string $value, ?string $fallback = null): ?string
    {
        if ($value === null || $value === '') {
            return $fallback;
        }
        $option = collect(static::grouped()[$list] ?? [])->firstWhere('value', $value);

        return $option ? static::localized($option) : ($fallback ?? Str::ucfirst(str_replace('_', ' ', $value)));
    }

    /** Libellé dans la langue affichée (anglais si renseigné sur la version /en, sinon français). */
    protected static function localized(array $option): string
    {
        return \App\Support\Locale::isEn() && filled($option['label_en'] ?? null) ? $option['label_en'] : $option['label'];
    }

    public static function has(string $list, ?string $value): bool
    {
        return $value !== null && array_key_exists($value, static::options($list));
    }

    public static function uniqueValue(string $list, string $label): string
    {
        $base = Str::limit(Str::slug($label, '_'), 70, '') ?: 'option';
        $value = $base;
        $i = 2;
        while (static::where('list', $list)->where('value', $value)->exists()) {
            $value = $base . '_' . $i++;
        }

        return $value;
    }

    public function usageCount(): int
    {
        return Lookups::usageCount($this->list, $this->value);
    }

    public function scopeForList(Builder $query, string $list): Builder
    {
        return $query->where('list', $list);
    }
}
