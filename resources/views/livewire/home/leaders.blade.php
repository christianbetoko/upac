{{-- Page d'accueil : la gouvernance prend la parole --}}
@if($leaders->isNotEmpty())
<section class="upac-hm-section is-dark upac-hm-leaders">
    <div class="container">
        <div class="upac-hm-head is-center upac-reveal">
            <span class="upac-hm-eyebrow">{{ $home->text('leaders.eyebrow') }}</span>
            <h2 class="upac-hm-title">{{ $home->title('leaders.title') }}</h2>
        </div>
        <div class="row g-4">
            @foreach($leaders as $leader)
                <div class="col-lg-6">
                    <article class="upac-hm-leader upac-reveal" style="--d: {{ $loop->index * 120 }}ms">
                        <div class="upac-hm-leader-photo">
                            @if($leader['member']->photoUrl())
                                <img src="{{ $leader['member']->photoUrl() }}" alt="{{ $leader['member']->name }}" loading="lazy">
                            @else
                                <span>{{ $leader['member']->initials() }}</span>
                            @endif
                        </div>
                        <div class="upac-hm-leader-body">
                            <i class="ri-double-quotes-l" aria-hidden="true"></i>
                            <blockquote>{{ $leader['quote'] }}</blockquote>
                            <strong>{{ $leader['member']->name }}</strong>
                            <span>{{ $leader['member']->role }}</span>
                            @if(filled($leader['page'] ?? null))<a href="{{ route('page', $leader['page']) }}" class="upac-hm-link is-light">{{ __('Lire son message') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>@endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
