{{-- Bouton de langue FR / EN : même page dans l'autre langue. --}}
<span class="upac-lang {{ $class ?? '' }}" role="group" aria-label="{{ __('Langue du site') }}">
    @foreach(\App\Support\Locale::SUPPORTED as $code => $label)
        <a href="{{ \App\Support\Locale::switchUrl($code) }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ $label }}"
           @class(['is-active' => app()->getLocale() === $code]) @if(app()->getLocale() === $code) aria-current="true" @endif>{{ strtoupper($code) }}</a>
    @endforeach
</span>
@once
    <style>
        .upac-lang { display: inline-flex; align-items: center; padding: 3px; border-radius: 50px; background: rgba(255, 255, 255, .12); gap: 2px; }
        .upac-lang a { padding: 4px 10px; border-radius: 50px; font-size: 12.5px; font-weight: 700; letter-spacing: .5px; color: inherit; text-decoration: none; opacity: .8; }
        .upac-lang a.is-active { background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); opacity: 1; }
        .upac-lang a:hover:not(.is-active) { opacity: 1; }
        .upac-lang.is-light { background: #eef2f7; color: var(--upac-navy, #001F38); }
    </style>
@endonce
