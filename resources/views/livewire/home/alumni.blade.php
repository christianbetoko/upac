{{-- Page d'accueil : alumni --}}
@if($alumni->isNotEmpty())
<section class="upac-hm-section is-cream upac-hm-alumni" x-data="{
        scroll(dir) { const t = this.$refs.track; t.scrollBy({ left: dir * (t.firstElementChild.offsetWidth + 24), behavior: 'smooth' }); }
    }">
    <div class="container">
        <div class="upac-hm-head is-split upac-reveal">
            <div>
                <span class="upac-hm-eyebrow">{{ $home->text('alumni.eyebrow') }}</span>
                <h2 class="upac-hm-title">{{ $home->title('alumni.title') }}</h2>
            </div>
            <div class="upac-hm-arrows">
                <button type="button" @click="scroll(-1)" aria-label="{{ __('Témoignage précédent') }}"><i class="ri-arrow-left-line"></i></button>
                <button type="button" @click="scroll(1)" aria-label="{{ __('Témoignage suivant') }}"><i class="ri-arrow-right-line"></i></button>
            </div>
        </div>
    </div>
    <div class="upac-hm-alumni-track" x-ref="track">
        @foreach($alumni as $alumnus)
            <article class="upac-hm-alumnus">
                <div class="upac-hm-alumnus-top">
                    <span class="upac-hm-alumnus-photo">
                        @if($alumnus->photoUrl())
                            <img src="{{ $alumnus->photoUrl() }}" alt="{{ $alumnus->name }}" loading="lazy">
                        @else
                            {{ $alumnus->initials() }}
                        @endif
                    </span>
                    <span>
                        <strong>{{ $alumnus->name }}</strong>
                        @if($alumnus->current_position)<small>{{ $alumnus->current_position }}</small>@endif
                    </span>
                </div>
                @if($alumnus->headline)<h3>{{ $alumnus->headline }}</h3>@endif
                <p>{{ \Illuminate\Support\Str::limit((string) $alumnus->testimony, 210) }}</p>
                <div class="upac-hm-alumnus-foot">
                    @if($alumnus->degree)<span><i class="ri-graduation-cap-line" aria-hidden="true"></i> {{ $alumnus->degree }}</span>@endif
                    @if($alumnus->country)<span><i class="ri-map-pin-2-line" aria-hidden="true"></i> {{ $alumnus->country }}</span>@endif
                </div>
            </article>
        @endforeach
    </div>
    <div class="container">
        <a href="{{ route('page', 'alumni') }}" class="upac-hm-link">{{ __('Lire tous les témoignages') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
    </div>
</section>
@endif
