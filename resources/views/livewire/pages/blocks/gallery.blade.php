@php
    $shots = collect($data['items'] ?? [])->filter(fn ($i) => filled($i['image'] ?? null))
        ->map(fn ($i) => ['src' => $img($i['image']), 'caption' => $i['caption'] ?? '', 'sub' => $i['subcaption'] ?? ''])->values();
@endphp
<div class="container" x-data="{ shots: @js($shots), current: null,
        show(i) { this.current = i }, move(d) { this.current = (this.current + d + this.shots.length) % this.shots.length } }"
     @keydown.escape.window="current = null" @keydown.arrow-right.window="current !== null && move(1)" @keydown.arrow-left.window="current !== null && move(-1)">
    @include('livewire.pages.blocks._heading', ['center' => true])
    <div class="upac-pg-gallery">
        @foreach($shots as $shot)
        <button type="button" class="upac-pg-shot upac-reveal" style="--d: {{ ($loop->index % 5) * 70 }}ms" @click="show({{ $loop->index }})" aria-label="Agrandir : {{ $shot['caption'] }}">
            <img src="{{ $shot['src'] }}" alt="{{ $shot['caption'] }}" loading="lazy">
            @if($shot['caption'] || $shot['sub'])
            <figcaption>
                @if($shot['caption'])<strong>{{ $shot['caption'] }}</strong>@endif
                @if($shot['sub'])<span>{{ $shot['sub'] }}</span>@endif
            </figcaption>
            @endif
        </button>
        @endforeach
    </div>
    <template x-teleport="body">
        <div class="upac-pg-lightbox" x-show="current !== null" x-transition.opacity x-cloak @click.self="current = null" role="dialog" aria-modal="true">
            <template x-if="current !== null">
                <div class="text-center">
                    <img :src="shots[current].src" :alt="shots[current].caption">
                    <p><strong x-text="shots[current].caption"></strong><span x-text="shots[current].sub"></span></p>
                </div>
            </template>
            <button type="button" class="is-close" @click="current = null" aria-label="{{ __('Fermer') }}"><i class="ri-close-line"></i></button>
            <button type="button" class="is-prev" @click="move(-1)" x-show="shots.length > 1" aria-label="{{ __('Précédente') }}"><i class="ri-arrow-left-s-line"></i></button>
            <button type="button" class="is-next" @click="move(1)" x-show="shots.length > 1" aria-label="{{ __('Suivante') }}"><i class="ri-arrow-right-s-line"></i></button>
        </div>
    </template>
</div>
