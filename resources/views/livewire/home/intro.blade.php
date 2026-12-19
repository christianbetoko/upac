{{-- Page d'accueil : l'upac en bref --}}
<section class="upac-hm-section upac-hm-intro">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="upac-hm-collage upac-reveal">
                    <figure class="upac-hm-collage-main"><img src="{{ $home->image('intro.image_main') }}" alt="{{ __('Le campus de l\'UPAC à Mont-Ngafula') }}" loading="lazy"></figure>
                    <figure class="upac-hm-collage-small"><img src="{{ $home->image('intro.image_small') }}" alt="{{ __('Un amphithéâtre de l\'UPAC') }}" loading="lazy"></figure>
                    <div class="upac-hm-collage-badge">
                        <strong>{{ $home->text('intro.badge_value') }}</strong>
                        <span>{{ $home->text('intro.badge_text') }}</span>
                    </div>
                    <div class="upac-hm-collage-chip"><i class="ri-shield-check-line" aria-hidden="true"></i> {{ $home->text('intro.chip') }}</div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="upac-hm-head upac-reveal" style="--d: 100ms">
                    <span class="upac-hm-eyebrow">{{ $home->text('intro.eyebrow') }}</span>
                    <h2 class="upac-hm-title">{{ $home->title('intro.title') }}</h2>
                </div>
                <div class="upac-reveal" style="--d: 180ms">
                    <p class="upac-hm-lead">{{ $home->text('intro.lead') }}</p>
                    @if(filled($home->text('intro.text')))<p>{{ $home->text('intro.text') }}</p>@endif
                    @if($home->strings('intro.checks'))
                    <ul class="upac-hm-checks">
                        @foreach($home->strings('intro.checks') as $check)
                            <li><i class="ri-check-line" aria-hidden="true"></i> {{ $check }}</li>
                        @endforeach
                    </ul>
                    @endif
                    <div class="upac-hm-actions">
                        <a href="{{ $home->link($home->get('intro.button_url')) }}" class="upac-hm-btn is-blue">{{ $home->text('intro.button_label') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                        @if(filled($home->text('intro.link_label')))<a href="{{ $home->link($home->get('intro.link_url')) }}" class="upac-hm-link">{{ $home->text('intro.link_label') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
