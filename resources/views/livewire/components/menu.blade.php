{{-- Menu principal : géré dans le backoffice (Informations & Paramètres du Site → Menu du site). --}}
@php
    $menu = \App\Models\MenuItem::tree();
    $menuUrl = fn ($url) => $url && str_starts_with($url, '/') ? url($url) : $url;
    $menuTarget = fn ($node) => ! empty($node['new_tab']) ? 'target="_blank" rel="noopener"' : '';
@endphp
<ul class="multipage-menu">
    @foreach($menu as $item)
        @php
            $isMega = collect($item['children'])->contains(fn ($c) => ! empty($c['children'])) || ! empty($item['promo']);
            $active = \App\Models\MenuItem::isActive($item) ? 'active' : '';
        @endphp

        @if(empty($item['children']))
            <li class="{{ $active }}">
                <a href="{{ $menuUrl($item['url']) }}" {!! $menuTarget($item) !!}>{{ $item['label'] }}</a>
            </li>

        @elseif($isMega)
            <li class="menu-item-has-children rs-mega-menu {{ $active }}">
                <a href="{{ $item['url'] ? $menuUrl($item['url']) : 'javascript:void(0)' }}">{{ $item['label'] }}</a>
                <ul class="mega-menu mega-grid">
                    @foreach($item['children'] as $column)
                        <li class="rs-menu-item">
                            <a @if($column['url']) href="{{ $menuUrl($column['url']) }}" {!! $menuTarget($column) !!} @endif class="title">
                                @if($column['icon'])<i class="{{ $column['icon'] }}" aria-hidden="true"></i>@endif{{ $column['label'] }}
                            </a>
                            @if(! empty($column['children']))
                                <ul>
                                    @foreach($column['children'] as $link)
                                        <li class="{{ \App\Models\MenuItem::isActive($link) ? 'active' : '' }}"><a href="{{ $menuUrl($link['url']) }}" {!! $menuTarget($link) !!}>{{ $link['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                    @if(! empty($item['promo']))
                        @php($promo = $item['promo'])
                        <li class="upac-mega-promo">
                            <a href="{{ $menuUrl($promo['url']) }}"
                               class="upac-mega-promo-card {{ ($promo['style'] ?? 'photo') === 'tech' ? 'is-tech' : '' }}"
                               @if(($promo['style'] ?? 'photo') !== 'tech' && ! empty($promo['image'])) style="--promo-img: url('{{ asset('storage/' . $promo['image']) }}')" @endif>
                                @if(! empty($promo['tag']))<span class="upac-mega-promo-tag">{{ \App\Models\MenuItem::promoText($promo['tag']) }}</span>@endif
                                <strong>{{ \App\Models\MenuItem::promoText($promo['title']) }}</strong>
                                <span class="upac-mega-promo-link">{{ $promo['cta'] ?: 'Découvrir' }} <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>

        @else
            <li class="menu-item-has-children {{ $active }}">
                <a href="{{ $item['url'] ? $menuUrl($item['url']) : 'javascript:void(0)' }}">{{ $item['label'] }}</a>
                <ul class="submenu last-children">
                    @foreach($item['children'] as $link)
                        <li class="{{ \App\Models\MenuItem::isActive($link) ? 'active' : '' }}"><a href="{{ $menuUrl($link['url']) }}" {!! $menuTarget($link) !!}>{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </li>
        @endif
    @endforeach
</ul>
