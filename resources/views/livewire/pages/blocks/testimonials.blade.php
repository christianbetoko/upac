@php
    $items = collect($data['items'] ?? []);
    [$stories, $portraits] = $items->partition(fn ($i) => filled($i['text'] ?? null));
@endphp
<div class="container">
    @include('livewire.pages.blocks._heading', ['center' => true])
    @if($stories->isNotEmpty())
    <div class="upac-pg-testimonials">
        @foreach($stories as $story)
        @php($photo = $img($story['photo'] ?? null))
        @php($long = mb_strlen($story['text']) > 700)
        <article class="upac-pg-testimonial upac-reveal" x-data="{ open: false }">
            <div class="upac-pg-testimonial-photo">
                @if($photo)<img src="{{ $photo }}" alt="{{ $story['name'] }}" loading="lazy">@endif
                <div class="upac-pg-testimonial-who">
                    <strong>{{ $story['name'] }}</strong>
                    @if(filled($story['role'] ?? null))<span>{{ $story['role'] }}</span>@endif
                    @if(filled($story['origin'] ?? null))<span class="upac-pg-flag"><i class="ri-map-pin-2-fill"></i> {{ $story['origin'] }}</span>@endif
                </div>
            </div>
            <div>
                @if(filled($story['title'] ?? null))<h3>{{ $story['title'] }}</h3>@endif
                <div class="upac-pg-testimonial-text {{ $long ? 'is-clamped' : '' }}" @if($long) :class="{ 'is-clamped': !open }" @endif>{!! nl2br(e($story['text'])) !!}</div>
                @if($long)
                    <button type="button" class="upac-pg-readmore" @click="open = !open" x-text="open ? 'Réduire' : 'Lire tout le témoignage'">Lire tout le témoignage</button>
                @endif
            </div>
        </article>
        @endforeach
    </div>
    @endif
    @if($portraits->isNotEmpty())
    <div class="upac-pg-portraits">
        @foreach($portraits as $p)
        @php($photo = $img($p['photo'] ?? null))
        <div class="upac-pg-portrait-mini upac-reveal" style="--d: {{ ($loop->index % 4) * 70 }}ms">
            @if($photo)<img src="{{ $photo }}" alt="{{ $p['name'] }}" loading="lazy">@endif
            <div>
                <strong>{{ $p['name'] }}</strong>
                @if(filled($p['role'] ?? null))<span>{{ $p['role'] }}</span>@endif
                @if(filled($p['origin'] ?? null))<span><i class="ri-map-pin-2-line"></i> {{ $p['origin'] }}</span>@endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
