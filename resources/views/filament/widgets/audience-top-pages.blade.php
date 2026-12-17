{{-- Pages les plus vues : styles en ligne, le thème Filament compilé ne contient pas de classes Tailwind arbitraires. --}}
<x-filament-widgets::widget>
    <x-filament::section heading="Pages les plus vues" description="Classement des 10 pages les plus consultées.">
        <x-slot name="afterHeader">
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="period">
                    @foreach ($periods as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </x-slot>

        @if ($rows->isEmpty())
            <div style="padding: 2rem 0; text-align: center; opacity: .6;">
                Aucune page vue sur cette période pour l'instant.
            </div>
        @else
            <ol style="display: flex; flex-direction: column; gap: .7rem; margin: 0; padding: 0; list-style: none;">
                @foreach ($rows as $i => $row)
                    <li>
                        <div style="display: flex; align-items: baseline; gap: .6rem; font-size: .875rem;">
                            <span style="flex: none; width: 1.5rem; height: 1.5rem; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 700; {{ $i < 3 ? 'background:#f59e0b;color:#fff;' : 'background:rgba(148,163,184,.2);' }}">{{ $i + 1 }}</span>
                            <a href="{{ url($row['path']) }}" target="_blank" rel="noopener" title="{{ $row['path'] }}"
                               style="flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 500;">
                                {{ $row['label'] }}
                            </a>
                            <span style="flex: none; font-variant-numeric: tabular-nums; font-weight: 600;">{{ number_format($row['views'], 0, ',', ' ') }}</span>
                            <span style="flex: none; width: 6.5rem; text-align: right; font-size: .75rem; opacity: .6;">{{ number_format($row['visitors'], 0, ',', ' ') }} visiteur{{ $row['visitors'] > 1 ? 's' : '' }}</span>
                        </div>
                        <div style="margin: .35rem 0 0 2.1rem; height: .4rem; border-radius: 9999px; background: rgba(148,163,184,.18); overflow: hidden;">
                            <div style="height: 100%; width: {{ max(2, round($row['views'] * 100 / $max)) }}%; border-radius: 9999px; background: linear-gradient(90deg, #fbbf24, #d97706);"></div>
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
