{{-- Menu mobile et tablette (< 1200 px) : tiroir plein écran, construit depuis le menu géré au backoffice. --}}
@php
    $menu = \App\Models\MenuItem::tree();
    $menuUrl = fn ($url) => $url && str_starts_with($url, '/') ? url($url) : $url;
    $logo = $enterprise?->logo_without_bg ? asset('storage/' . $enterprise->logo_without_bg) : asset('assets/images/logo.png');
    $activeIndex = collect($menu)->search(fn ($item) => ! empty($item['children']) && \App\Models\MenuItem::isActive($item));
@endphp
<div class="upac-dw" id="upac-drawer"
     x-data="{
        open: false, item: null, startX: null, dx: 0, lastFocus: null,
        greet() { const h = new Date().getHours(); return h < 12 ? @js(__('Bonjour')) : (h < 18 ? @js(__('Bon après-midi')) : @js(__('Bonsoir'))); },
        show() {
            this.lastFocus = document.activeElement; this.open = true; this.item = {{ $activeIndex === false ? 'null' : $activeIndex }};
            document.documentElement.classList.add('upac-dw-lock');
            this.$nextTick(() => this.$refs.close.focus());
        },
        hide() {
            if (! this.open) return;
            this.open = false; this.dx = 0;
            document.documentElement.classList.remove('upac-dw-lock');
            this.lastFocus?.focus?.();
        },
        toggle() { this.open ? this.hide() : this.show(); },
        touchStart(e) { this.startX = e.touches[0].clientX; },
        touchMove(e) { if (this.startX !== null) this.dx = Math.max(0, e.touches[0].clientX - this.startX); },
        touchEnd() { if (this.dx > 90) this.hide(); this.startX = null; this.dx = 0; },
     }"
     x-init="$watch('open', v => window.dispatchEvent(new CustomEvent('upac-menu-state', { detail: v })));
             window.matchMedia('(min-width: 1200px)').addEventListener('change', e => e.matches && hide());"
     @upac-menu-toggle.window="toggle()"
     @keydown.escape.window="hide()"
     :class="{ 'is-open': open }">

    <div class="upac-dw-backdrop" @click="hide()"></div>

    <aside class="upac-dw-panel" role="dialog" aria-modal="true" aria-label="{{ __('Menu') }}" :aria-hidden="(! open).toString()"
           :style="dx ? `transform: translateX(${dx}px); transition: none` : ''"
           @touchstart.passive="touchStart" @touchmove.passive="touchMove" @touchend="touchEnd" x-trap.noscroll.inert="open">
        <span class="upac-dw-glow" aria-hidden="true"></span>
        <span class="upac-dw-ring" aria-hidden="true"></span>

        <div class="upac-dw-head">
            <a href="{{ route('home') }}" class="upac-dw-brand">
                <span class="upac-dw-brand-logo"><img src="{{ $logo }}" alt="" width="44" height="47"></span>
                <span><strong>U.PA.C</strong><small>{{ __('Université Panafricaine du Congo') }}</small></span>
            </a>
            <button type="button" class="upac-dw-close" x-ref="close" @click="hide()" aria-label="{{ __('Fermer le menu') }}">
                <span></span><span></span>
            </button>
        </div>

        <div class="upac-dw-scroll" data-lenis-prevent>
            <p class="upac-dw-hello" style="--i: 0"><span x-text="greet()">{{ __('Bonjour') }}</span> 👋 <em>{{ __('Où souhaitez-vous aller ?') }}</em></p>

            <button type="button" class="upac-dw-search" style="--i: 1" @click="hide(); $nextTick(() => window.dispatchEvent(new CustomEvent('upac-search-open')))">
                <i class="ri-search-line" aria-hidden="true"></i> <span>{{ __('Rechercher sur le site…') }}</span>
            </button>

            <div class="upac-dw-quick" style="--i: 1">
                <a href="{{ route('admission') }}" class="is-main">
                    <i class="ri-graduation-cap-line" aria-hidden="true"></i>
                    <strong>{{ __('Admission') }}</strong><small>{{ __('Inscriptions ouvertes') }}</small>
                </a>
                <a href="{{ url(config('app.ent_url')) }}" target="_blank" rel="noopener">
                    <i class="ri-login-circle-line" aria-hidden="true"></i>
                    <strong>{{ __('Espace ENT') }}</strong><small>{{ __('Se connecter') }}</small>
                </a>
                <a href="{{ route('faq') }}">
                    <i class="ri-question-answer-line" aria-hidden="true"></i>
                    <strong>{{ __('FAQ') }}</strong><small>{{ __('Vos questions') }}</small>
                </a>
                <a href="{{ route('contact') }}">
                    <i class="ri-map-pin-line" aria-hidden="true"></i>
                    <strong>{{ __('Contact') }}</strong><small>{{ __('Nous écrire') }}</small>
                </a>
            </div>

            <nav class="upac-dw-nav" aria-label="{{ __('Navigation principale') }}">
                <ol>
                    @foreach($menu as $i => $node)
                        @php($active = \App\Models\MenuItem::isActive($node))
                        <li class="upac-dw-item {{ $active ? 'is-active' : '' }}" style="--i: {{ $i + 2 }}" :class="{ 'is-expanded': item === {{ $i }} }">
                            @if(empty($node['children']))
                                <a href="{{ $menuUrl($node['url']) }}" class="upac-dw-link" @if(! empty($node['new_tab'])) target="_blank" rel="noopener" @endif @click="hide()" @if($active) aria-current="page" @endif>
                                    <span class="upac-dw-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="upac-dw-label">{{ $node['label'] }}</span>
                                    <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                                </a>
                            @else
                                <button type="button" class="upac-dw-link" @click="item = item === {{ $i }} ? null : {{ $i }}" :aria-expanded="(item === {{ $i }}).toString()" aria-controls="upac-dw-sub-{{ $i }}">
                                    <span class="upac-dw-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="upac-dw-label">{{ $node['label'] }}</span>
                                    <i class="ri-add-line upac-dw-plus" aria-hidden="true"></i>
                                </button>
                                <div class="upac-dw-sub" id="upac-dw-sub-{{ $i }}" x-show="item === {{ $i }}" x-collapse x-cloak>
                                    <div class="upac-dw-sub-inner">
                                        @if($node['url'])
                                            <a href="{{ $menuUrl($node['url']) }}" class="upac-dw-overview" @click="hide()">{{ __('Vue d\'ensemble') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                                        @endif
                                        @foreach($node['children'] as $child)
                                            @if(! empty($child['children']))
                                                <div class="upac-dw-group">
                                                    <p class="upac-dw-group-title">
                                                        @if($child['icon'])<i class="{{ $child['icon'] }}" aria-hidden="true"></i>@endif
                                                        @if($child['url'])<a href="{{ $menuUrl($child['url']) }}" @click="hide()">{{ $child['label'] }}</a>@else{{ $child['label'] }}@endif
                                                    </p>
                                                    <ul>
                                                        @foreach($child['children'] as $link)
                                                            <li><a href="{{ $menuUrl($link['url']) }}" @if(! empty($link['new_tab'])) target="_blank" rel="noopener" @endif @click="hide()" @class(['is-active' => \App\Models\MenuItem::isActive($link)])>{{ $link['label'] }}</a></li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @else
                                                <a href="{{ $menuUrl($child['url']) }}" class="upac-dw-sublink" @if(! empty($child['new_tab'])) target="_blank" rel="noopener" @endif @click="hide()" @class(['is-active' => \App\Models\MenuItem::isActive($child)])>
                                                    @if($child['icon'])<i class="{{ $child['icon'] }}" aria-hidden="true"></i>@endif{{ $child['label'] }}
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>

            <div class="upac-dw-foot" style="--i: {{ count($menu) + 2 }}">
                <div class="upac-dw-foot-row">
                    <span class="upac-dw-foot-label">{{ __('Langue') }}</span>
                    @include('partials.lang-switch')
                </div>
                @if($enterprise?->phones() || $enterprise?->email)
                    <div class="upac-dw-contact">
                        @if($enterprise->phones())
                            <a href="{{ $enterprise->telLink() }}"><i class="ri-phone-line" aria-hidden="true"></i> {{ $enterprise->phones()[0] }}</a>
                        @endif
                        @if($enterprise->email)
                            <a href="mailto:{{ $enterprise->email }}"><i class="ri-mail-line" aria-hidden="true"></i> {{ $enterprise->email }}</a>
                        @endif
                    </div>
                @endif
                @if($socials->isNotEmpty())
                    <ul class="upac-dw-social" aria-label="{{ __('Suivez-nous') }}">
                        @foreach($socials as $social)
                            <li><a href="{{ $social->url }}" target="_blank" rel="noopener" aria-label="{{ $social->name ?? __('Réseau social') }}"><i class="{{ $social->icon }}" aria-hidden="true"></i></a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="upac-dw-cta">
            <a href="{{ route('admission') }}" @click="hide()">
                <span>{{ __('Candidater à l\'UPAC') }}</span>
                <i class="ri-arrow-right-line" aria-hidden="true"></i>
            </a>
        </div>
    </aside>
</div>

<style>
    [x-cloak] { display: none !important; }
    html.upac-dw-lock, html.upac-dw-lock body { overflow: hidden !important; }
    html.upac-dw-lock .upac-chat-launcher, html.upac-dw-lock .backtotop-wrap, html.upac-dw-lock .rs-backtotop { opacity: 0 !important; pointer-events: none !important; }

    .upac-dw { position: fixed; inset: 0; z-index: 1200; pointer-events: none; visibility: hidden; transition: visibility 0s linear .5s; }
    .upac-dw.is-open { pointer-events: auto; visibility: visible; transition-delay: 0s; }
    .upac-dw-backdrop { position: absolute; inset: 0; background: rgba(0, 18, 33, .55); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); opacity: 0; transition: opacity .4s ease; }
    .upac-dw.is-open .upac-dw-backdrop { opacity: 1; }

    .upac-dw-panel {
        position: absolute; top: 0; right: 0; bottom: 0; width: min(460px, 100%);
        display: flex; flex-direction: column; overflow: hidden; color: #fff;
        background: radial-gradient(120% 60% at 100% 0%, #0b5a94 0%, transparent 60%), linear-gradient(165deg, #003a65 0%, #001f38 55%, #00141f 100%);
        box-shadow: -30px 0 80px -20px rgba(0, 0, 0, .5);
        transform: translateX(105%); transition: transform .55s cubic-bezier(.77, 0, .175, 1);
    }
    .upac-dw.is-open .upac-dw-panel { transform: translateX(0); }

    .upac-dw-glow { position: absolute; width: 340px; height: 340px; left: -120px; bottom: 60px; border-radius: 50%; background: radial-gradient(circle, rgba(253, 199, 47, .22), transparent 65%); pointer-events: none; }
    .upac-dw-ring { position: absolute; width: 420px; height: 420px; right: -210px; top: 140px; border: 1px solid rgba(255, 255, 255, .07); border-radius: 50%; box-shadow: 0 0 0 60px rgba(255, 255, 255, .025), 0 0 0 120px rgba(255, 255, 255, .02); pointer-events: none; }

    .upac-dw-head { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 20px; border-bottom: 1px solid rgba(255, 255, 255, .08); }
    .upac-dw-brand { display: flex; align-items: center; gap: 12px; color: #fff; text-decoration: none; min-width: 0; }
    .upac-dw-brand-logo { flex: none; display: grid; place-items: center; width: 50px; height: 50px; border-radius: 14px; background: #fff; box-shadow: 0 6px 20px -6px rgba(0, 0, 0, .4); }
    .upac-dw-brand-logo img { width: auto; height: 40px; }
    .upac-dw-brand strong { display: block; font-family: var(--rs-ff-title, 'Bitter', serif); font-size: 20px; letter-spacing: .5px; line-height: 1.1; }
    .upac-dw-brand small { display: block; font-size: 11.5px; opacity: .7; line-height: 1.3; }

    .upac-dw-close { position: relative; flex: none; width: 46px; height: 46px; border: 1px solid rgba(255, 255, 255, .18); border-radius: 50%; background: rgba(255, 255, 255, .06); cursor: pointer; transition: background .3s ease, border-color .3s ease, transform .5s cubic-bezier(.34, 1.56, .64, 1); }
    .upac-dw-close span { position: absolute; left: 50%; top: 50%; width: 18px; height: 2px; margin: -1px 0 0 -9px; border-radius: 2px; background: #fff; transform: rotate(45deg); transition: background .3s ease; }
    .upac-dw-close span + span { transform: rotate(-45deg); }
    .upac-dw-close:hover, .upac-dw-close:focus-visible { background: var(--upac-yellow, #fdc72f); border-color: var(--upac-yellow, #fdc72f); transform: rotate(90deg); outline: none; }
    .upac-dw-close:hover span, .upac-dw-close:focus-visible span { background: var(--upac-navy, #001f38); }

    .upac-dw-scroll { position: relative; flex: 1; overflow-y: auto; overscroll-behavior: contain; padding: 22px 20px 28px; scrollbar-width: thin; scrollbar-color: rgba(255, 255, 255, .2) transparent; }

    /* Apparition en cascade */
    .upac-dw-hello, .upac-dw-search, .upac-dw-quick, .upac-dw-item, .upac-dw-foot { opacity: 0; transform: translateX(40px); transition: opacity .45s ease, transform .55s cubic-bezier(.22, 1, .36, 1); }
    .upac-dw.is-open .upac-dw-hello, .upac-dw.is-open .upac-dw-search, .upac-dw.is-open .upac-dw-quick, .upac-dw.is-open .upac-dw-item, .upac-dw.is-open .upac-dw-foot { opacity: 1; transform: none; transition-delay: calc(.18s + var(--i, 0) * .045s); }

    .upac-dw-hello { margin: 0 0 16px; font-family: var(--rs-ff-title, 'Bitter', serif); font-size: 24px; font-weight: 700; line-height: 1.25; color: #fff; }
    .upac-dw-hello em { display: block; font-family: inherit; font-style: normal; font-size: 15px; font-weight: 400; color: rgba(255, 255, 255, .65); margin-top: 2px; font-family: var(--rs-ff-body, inherit); }

    .upac-dw-search { display: flex; align-items: center; gap: 10px; width: 100%; margin: 0 0 16px; padding: 13px 16px; border: 1px solid rgba(255, 255, 255, .16); border-radius: 16px; background: rgba(255, 255, 255, .08); color: rgba(255, 255, 255, .75); font-size: 15px; text-align: left; cursor: pointer; transition: background .25s ease, border-color .25s ease; }
    .upac-dw-search i { font-size: 19px; color: var(--upac-yellow, #fdc72f); }
    .upac-dw-search:hover { background: rgba(255, 255, 255, .14); border-color: rgba(253, 199, 47, .6); color: #fff; }
    .upac-dw-quick { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 26px; }
    .upac-dw-quick a { position: relative; display: flex; flex-direction: column; gap: 2px; padding: 14px; border: 1px solid rgba(255, 255, 255, .1); border-radius: 18px; background: rgba(255, 255, 255, .05); color: #fff; text-decoration: none; overflow: hidden; transition: transform .3s ease, background .3s ease, border-color .3s ease; }
    .upac-dw-quick a i { display: inline-grid; place-items: center; width: 38px; height: 38px; margin-bottom: 8px; border-radius: 12px; background: rgba(255, 255, 255, .1); font-size: 19px; color: var(--upac-yellow, #fdc72f); }
    .upac-dw-quick a strong { font-size: 15px; line-height: 1.2; }
    .upac-dw-quick a small { font-size: 12px; opacity: .65; }
    .upac-dw-quick a:hover, .upac-dw-quick a:focus-visible { transform: translateY(-3px); background: rgba(255, 255, 255, .1); border-color: rgba(255, 255, 255, .22); color: #fff; }
    .upac-dw-quick a.is-main { background: linear-gradient(140deg, #fdc72f, #f5a623); border-color: transparent; color: var(--upac-navy, #001f38); box-shadow: 0 14px 30px -14px rgba(253, 199, 47, .7); }
    .upac-dw-quick a.is-main i { background: rgba(0, 31, 56, .12); color: var(--upac-navy, #001f38); }
    .upac-dw-quick a.is-main small { opacity: .75; }
    .upac-dw-quick a.is-main::after { content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .55), transparent); transform: skewX(-20deg); animation: upac-dw-shine 3.8s ease-in-out 1.2s infinite; }
    @keyframes upac-dw-shine { 0%, 70% { left: -60%; } 100% { left: 130%; } }

    .upac-dw-nav ol { list-style: none; margin: 0; padding: 0; }
    .upac-dw-item { border-bottom: 1px solid rgba(255, 255, 255, .08); }
    .upac-dw-link { display: flex; align-items: center; gap: 14px; width: 100%; padding: 15px 2px; border: 0; background: none; color: #fff; text-align: left; text-decoration: none; cursor: pointer; }
    .upac-dw-num { flex: none; width: 24px; font-size: 12px; font-weight: 700; letter-spacing: 1px; color: rgba(255, 255, 255, .35); font-variant-numeric: tabular-nums; transition: color .3s ease; }
    .upac-dw-label { flex: 1; font-family: var(--rs-ff-title, 'Bitter', serif); font-size: 21px; font-weight: 600; line-height: 1.2; transition: transform .35s cubic-bezier(.22, 1, .36, 1), color .3s ease; }
    .upac-dw-link > i { flex: none; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; border: 1px solid rgba(255, 255, 255, .15); font-size: 17px; color: rgba(255, 255, 255, .8); transition: transform .4s cubic-bezier(.34, 1.56, .64, 1), background .3s ease, color .3s ease, border-color .3s ease; }
    .upac-dw-link:hover .upac-dw-label, .upac-dw-link:focus-visible .upac-dw-label { transform: translateX(6px); color: var(--upac-yellow, #fdc72f); }
    .upac-dw-link:hover .upac-dw-num, .upac-dw-item.is-expanded .upac-dw-num { color: var(--upac-yellow, #fdc72f); }
    .upac-dw-link:focus-visible { outline: none; }
    .upac-dw-item.is-expanded .upac-dw-plus { transform: rotate(135deg); background: var(--upac-yellow, #fdc72f); border-color: var(--upac-yellow, #fdc72f); color: var(--upac-navy, #001f38); }
    .upac-dw-item.is-expanded .upac-dw-label { color: var(--upac-yellow, #fdc72f); }
    .upac-dw-item.is-active > .upac-dw-link .upac-dw-label::after { content: ''; display: inline-block; width: 7px; height: 7px; margin-left: 10px; border-radius: 50%; background: var(--upac-yellow, #fdc72f); vertical-align: middle; box-shadow: 0 0 0 4px rgba(253, 199, 47, .2); }

    .upac-dw-sub-inner { margin: 0 0 16px 38px; padding: 4px 0 4px 16px; border-left: 2px solid rgba(253, 199, 47, .5); display: grid; gap: 4px; }
    .upac-dw-overview { display: inline-flex; align-items: center; gap: 6px; justify-self: start; margin-bottom: 6px; padding: 6px 14px; border-radius: 50px; background: rgba(253, 199, 47, .14); color: var(--upac-yellow, #fdc72f); font-size: 13.5px; font-weight: 700; text-decoration: none; }
    .upac-dw-overview:hover { background: var(--upac-yellow, #fdc72f); color: var(--upac-navy, #001f38); }
    .upac-dw-group { margin: 6px 0 8px; }
    .upac-dw-group-title { display: flex; align-items: center; gap: 8px; margin: 0 0 4px; font-size: 11.5px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: rgba(255, 255, 255, .5); }
    .upac-dw-group-title i { font-size: 15px; color: var(--upac-yellow, #fdc72f); }
    .upac-dw-group-title a { color: inherit; text-decoration: none; }
    .upac-dw-group ul { list-style: none; margin: 0; padding: 0; }
    .upac-dw-group a:not(.upac-dw-group-title a), .upac-dw-sublink { display: flex; align-items: center; gap: 8px; padding: 7px 0; color: rgba(255, 255, 255, .85); font-size: 15.5px; text-decoration: none; transition: color .25s ease, transform .3s ease; }
    .upac-dw-sublink i { font-size: 16px; color: var(--upac-yellow, #fdc72f); }
    .upac-dw-group li a:hover, .upac-dw-sublink:hover, .upac-dw-group li a:focus-visible, .upac-dw-sublink:focus-visible { color: #fff; transform: translateX(5px); }
    .upac-dw-group li a.is-active, .upac-dw-sublink.is-active { color: var(--upac-yellow, #fdc72f); font-weight: 600; }

    .upac-dw-foot { margin-top: 26px; display: grid; gap: 16px; }
    .upac-dw-foot-row { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-radius: 16px; background: rgba(255, 255, 255, .05); }
    .upac-dw-foot-label { font-size: 13px; font-weight: 600; opacity: .7; }
    .upac-dw-contact { display: grid; gap: 8px; }
    .upac-dw-contact a { display: flex; align-items: center; gap: 10px; color: rgba(255, 255, 255, .8); font-size: 14.5px; text-decoration: none; word-break: break-all; }
    .upac-dw-contact a i { display: grid; place-items: center; flex: none; width: 32px; height: 32px; border-radius: 10px; background: rgba(255, 255, 255, .08); color: var(--upac-yellow, #fdc72f); }
    .upac-dw-contact a:hover { color: #fff; }
    .upac-dw-social { list-style: none; display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; }
    .upac-dw-social a { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(255, 255, 255, .15); color: #fff; font-size: 17px; text-decoration: none; transition: background .3s ease, color .3s ease, transform .3s ease; }
    .upac-dw-social a:hover { background: var(--upac-yellow, #fdc72f); border-color: var(--upac-yellow, #fdc72f); color: var(--upac-navy, #001f38); transform: translateY(-3px); }

    .upac-dw-cta { position: relative; padding: 14px 20px calc(14px + env(safe-area-inset-bottom)); border-top: 1px solid rgba(255, 255, 255, .08); background: rgba(0, 20, 31, .6); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }
    .upac-dw-cta a { display: flex; align-items: center; justify-content: space-between; padding: 15px 22px; border-radius: 50px; background: #fff; color: var(--upac-navy, #001f38); font-weight: 700; font-size: 16px; text-decoration: none; transition: background .3s ease, transform .3s ease; }
    .upac-dw-cta a i { display: grid; place-items: center; width: 34px; height: 34px; margin-right: -10px; border-radius: 50%; background: var(--upac-navy, #001f38); color: var(--upac-yellow, #fdc72f); transition: transform .4s cubic-bezier(.34, 1.56, .64, 1); }
    .upac-dw-cta a:hover { background: var(--upac-yellow, #fdc72f); color: var(--upac-navy, #001f38); }
    .upac-dw-cta a:hover i { transform: translateX(4px) rotate(-45deg); }

    @media (min-width: 1200px) { .upac-dw { display: none; } }
    @media (max-width: 380px) { .upac-dw-label { font-size: 19px; } .upac-dw-quick a { padding: 12px; } }
    @media (prefers-reduced-motion: reduce) {
        .upac-dw *, .upac-dw-panel { transition-duration: .01ms !important; animation: none !important; transition-delay: 0s !important; }
    }
</style>
