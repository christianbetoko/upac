{{-- Page d'accueil : accès rapides --}}
@php($quickItems = $home->items('quick.items'))
@if($quickItems)
<div class="upac-hm-quick">
    <div class="container">
        <div class="upac-hm-quick-grid upac-reveal">
            @foreach($quickItems as $item)
                @php($href = $home->link($item['url'] ?? ''))
                <a href="{{ $href }}" class="upac-hm-quick-item {{ ! empty($item['primary']) ? 'is-primary' : '' }}" @if($home::isExternal($href)) target="_blank" rel="noopener" @endif>
                    <i class="{{ $item['icon'] ?? 'ri-arrow-right-line' }}" aria-hidden="true"></i>
                    <span><strong>{{ $item['title'] ?? '' }}</strong>@if(filled($item['subtitle'] ?? null))<small>{{ $item['subtitle'] }}</small>@endif</span>
                    <i class="ri-arrow-right-up-line upac-hm-quick-arrow" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif
