{{-- Page d'accueil : admission --}}
<section class="upac-hm-section upac-hm-cta-wrap">
    <div class="container">
        <div class="upac-hm-cta upac-reveal">
            <div class="upac-hm-cta-text">
                <span class="upac-hm-cta-badge"><span></span> {{ $home->text('cta.badge') }}</span>
                <h2>{{ $home->title('cta.title') }}</h2>
                <p>{{ $home->text('cta.text') }}</p>
                <div class="upac-hm-actions">
                    <a href="{{ $home->link($home->get('cta.button_url')) }}" class="upac-hm-btn is-yellow">{{ $home->text('cta.button_label') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                    @if(filled($home->text('cta.second_label')))<a href="{{ $home->link($home->get('cta.second_url')) }}" class="upac-hm-btn is-glass">{{ $home->text('cta.second_label') }}</a>@endif
                </div>
            </div>
            @if($home->items('cta.steps'))
            <ol class="upac-hm-cta-steps">
                @foreach($home->items('cta.steps') as $step)
                    <li><span>{{ $loop->iteration }}</span><div><strong>{{ $step['title'] ?? '' }}</strong>@if(filled($step['text'] ?? null))<small>{{ $step['text'] }}</small>@endif</div></li>
                @endforeach
            </ol>
            @endif
        </div>
    </div>
</section>
