@php
    [$stories, $portraits] = \App\Models\Alumnus::forBlock($data)->partition(fn ($a) => filled($a->testimony));
@endphp
<div class="container">
    @include('livewire.pages.blocks._heading', ['center' => true])
    @if($stories->isNotEmpty())
    <div class="upac-pg-testimonials">
        @foreach($stories as $story)
        @php($long = mb_strlen($story->testimony) > 700)
        <article class="upac-pg-testimonial upac-reveal" x-data="{ open: false }">
            <div class="upac-pg-testimonial-photo">
                @if($story->photoUrl())
                    <img src="{{ $story->photoUrl() }}" alt="{{ $story->name }}" loading="lazy">
                @else
                    <div class="upac-pg-person-photo" style="margin: 0"><span class="upac-pg-person-initials">{{ $story->initials() }}</span></div>
                @endif
                <div class="upac-pg-testimonial-who">
                    <strong>{{ $story->name }}</strong>
                    @if($story->subtitle())<span>{{ $story->subtitle() }}</span>@endif
                    @if($story->country)<span class="upac-pg-flag"><i class="ri-map-pin-2-fill"></i> {{ $story->country }}</span>@endif
                </div>
            </div>
            <div>
                @if($story->headline)<h3>{{ $story->headline }}</h3>@endif
                <div class="upac-pg-testimonial-text {{ $long ? 'is-clamped' : '' }}" @if($long) :class="{ 'is-clamped': !open }" @endif>{!! nl2br(e($story->testimony)) !!}</div>
                @if($long)
                    <button type="button" class="upac-pg-readmore" @click="open = !open" x-text="open ? 'Réduire' : 'Lire tout le témoignage'">{{ __('Lire tout le témoignage') }}</button>
                @endif
            </div>
        </article>
        @endforeach
    </div>
    @endif
    @if($portraits->isNotEmpty())
    <div class="upac-pg-portraits">
        @foreach($portraits as $p)
        <div class="upac-pg-portrait-mini upac-reveal" style="--d: {{ ($loop->index % 4) * 70 }}ms">
            @if($p->photoUrl())
                <img src="{{ $p->photoUrl() }}" alt="{{ $p->name }}" loading="lazy">
            @else
                <span class="upac-pg-portrait-initials">{{ $p->initials() }}</span>
            @endif
            <div>
                <strong>{{ $p->name }}</strong>
                @if($p->subtitle())<span>{{ $p->subtitle() }}</span>@endif
                @if($p->country)<span><i class="ri-map-pin-2-line"></i> {{ $p->country }}</span>@endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
