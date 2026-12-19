{{-- Page d'accueil : pourquoi l'upac --}}
<section class="upac-hm-section upac-hm-why">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="upac-hm-why-aside upac-reveal">
                    <span class="upac-hm-eyebrow">{{ $home->text('why.eyebrow') }}</span>
                    <h2 class="upac-hm-title">{{ $home->title('why.title') }}</h2>
                    <p>{{ $home->text('why.text') }}</p>
                    <figure>
                        <img src="{{ $home->image('why.image') }}" alt="{{ __('Étudiants en salle informatique') }}" loading="lazy">
                        <figcaption><i class="ri-map-pin-2-fill" aria-hidden="true"></i> {{ $home->text('why.caption') }}</figcaption>
                    </figure>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="upac-hm-reasons">
                    @foreach($home->items('why.reasons') as $reason)
                            @php(['icon' => $icon, 'title' => $title, 'text' => $text] = $reason + ['icon' => 'ri-check-line', 'title' => '', 'text' => ''])
                        <div class="upac-hm-reason upac-reveal" style="--d: {{ ($loop->index % 2) * 90 }}ms">
                            <span class="upac-hm-reason-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <i class="{{ $icon }}" aria-hidden="true"></i>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
