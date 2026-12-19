{{-- Page d'accueil : chiffres --}}
<section class="upac-hm-stats">
    <div class="container">
        <div class="upac-hm-stats-grid">
            @foreach($stats as $stat)
                <div class="upac-hm-stat upac-reveal" style="--d: {{ $loop->index * 90 }}ms">
                    <strong><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}</strong>
                    <span class="upac-hm-stat-label">{{ $stat['label'] }}</span>
                    @if($stat['text'])<small>{{ $stat['text'] }}</small>@endif
                </div>
            @endforeach
        </div>
    </div>
</section>
