<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Bonjour {{ \Illuminate\Support\Str::before($user->name, ' ') ?: $user->name }}</x-slot>
        <x-slot name="description">Vos rôles : {{ implode(', ', $user->roleLabels()) }}</x-slot>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:10px;">
            @foreach($links as $link)
                <a href="{{ $link['url'] }}" style="display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:12px;border:1px solid rgba(127,127,127,.25);text-decoration:none;">
                    <x-filament::icon :icon="$link['icon']" style="width:22px;height:22px;flex:none;color:rgb(var(--primary-500, 245 158 11));" />
                    <span style="display:flex;flex-direction:column;line-height:1.25;">
                        <strong style="font-size:14px;">{{ $link['label'] }}</strong>
                        @if($link['readonly'])<span style="font-size:12px;opacity:.65;">Lecture seule</span>@endif
                    </span>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
