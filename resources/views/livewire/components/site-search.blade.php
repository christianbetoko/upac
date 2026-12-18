{{-- Recherche dans tout le site : fenêtre ouverte par la loupe du menu, Ctrl+K ou « / ». --}}
@php
    $hl = function (?string $text) use ($terms) {
        $safe = e((string) $text);
        $words = array_filter(array_map(fn ($t) => preg_quote(e($t), '/'), $terms));
        return $words ? preg_replace('/(' . implode('|', $words) . ')/iu', '<mark>$1</mark>', $safe) : $safe;
    };
    $popular = [__('Admission'), __('Frais'), __('Informatique'), __('Médecine'), __('Bourses'), __('Calendrier')];
@endphp
<div class="upac-sr" id="upac-search"
     x-data="{
        open: false, sel: -1, recent: [],
        init() {
            try { this.recent = JSON.parse(localStorage.getItem('upac-recent-search') || '[]'); } catch (e) { this.recent = []; }
        },
        show() {
            this.open = true; this.sel = -1;
            document.documentElement.classList.add('upac-sr-lock');
            // Curseur dans le champ : plusieurs essais le temps que la fenêtre devienne visible
            const input = this.$refs.input;
            [0, 60, 160, 320].forEach((ms) => setTimeout(() => {
                if (this.open && document.activeElement !== input) { input.focus({ preventScroll: true }); input.select(); }
            }, ms));
        },
        hide() {
            if (! this.open) return;
            this.open = false;
            document.documentElement.classList.remove('upac-sr-lock');
            document.activeElement?.blur?.();
        },
        links() { return [...this.$refs.results.querySelectorAll('a[data-result]')]; },
        move(step) {
            const list = this.links(); if (! list.length) return;
            this.sel = (this.sel + step + list.length) % list.length;
            list.forEach((a, i) => a.classList.toggle('is-selected', i === this.sel));
            list[this.sel].scrollIntoView({ block: 'nearest' });
        },
        go() {
            const list = this.links(); const a = list[this.sel >= 0 ? this.sel : 0];
            if (a) { this.remember(); window.location.href = a.href; }
        },
        remember() {
            const q = ($wire.q || '').trim(); if (q.length < 2) return;
            this.recent = [q, ...this.recent.filter((r) => r.toLowerCase() !== q.toLowerCase())].slice(0, 5);
            try { localStorage.setItem('upac-recent-search', JSON.stringify(this.recent)); } catch (e) {}
        },
        clearRecent() { this.recent = []; try { localStorage.removeItem('upac-recent-search'); } catch (e) {} },
        pick(text) { $wire.set('q', text); this.sel = -1; this.$refs.input.focus(); },
        askWill() { const q = $wire.q; this.hide(); Livewire.dispatch('will-ask', { question: q }); },
     }"
     @upac-search-open.window="show()"
     @keydown.window="
        if ((($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'k') || ($event.key === '/' && ! ['INPUT','TEXTAREA','SELECT'].includes(document.activeElement?.tagName) && ! document.activeElement?.isContentEditable)) { $event.preventDefault(); open ? hide() : show(); }
     "
     @keydown.escape.window="hide()"
     :class="{ 'is-open': open }">

    <div class="upac-sr-backdrop" @click="hide()"></div>

    <div class="upac-sr-panel" role="dialog" aria-modal="true" aria-label="{{ __('Rechercher sur le site') }}">
        <div class="upac-sr-head">
            <i class="ri-search-line upac-sr-icon" aria-hidden="true" wire:loading.remove wire:target="q"></i>
            <span class="upac-sr-spinner" aria-hidden="true" wire:loading wire:target="q"></span>
            <input type="search" x-ref="input" wire:model.live.debounce.300ms="q" maxlength="80" autocomplete="off" spellcheck="false"
                   placeholder="{{ __('Rechercher une formation, une actualité, une question…') }}" aria-label="{{ __('Rechercher sur le site') }}"
                   @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)" @keydown.enter.prevent="go()" @input="sel = -1">
            <button type="button" class="upac-sr-clear" x-show="$wire.q" x-cloak @click="pick('')" aria-label="{{ __('Effacer') }}"><i class="ri-close-circle-fill"></i></button>
            <button type="button" class="upac-sr-close" @click="hide()" aria-label="{{ __('Fermer') }}"><span class="upac-sr-kbd">Esc</span><i class="ri-close-line"></i></button>
        </div>

        <div class="upac-sr-body" x-ref="results" data-lenis-prevent>
            @if(mb_strlen(trim($q)) < 2)
                <template x-if="recent.length">
                    <div class="upac-sr-block">
                        <p class="upac-sr-label"><span><i class="ri-history-line"></i> {{ __('Recherches récentes') }}</span><button type="button" @click="clearRecent()">{{ __('Effacer') }}</button></p>
                        <div class="upac-sr-chips">
                            <template x-for="r in recent" :key="r"><button type="button" class="upac-sr-chip is-recent" @click="pick(r)"><i class="ri-time-line"></i> <span x-text="r"></span></button></template>
                        </div>
                    </div>
                </template>
                <div class="upac-sr-block">
                    <p class="upac-sr-label"><span><i class="ri-fire-line"></i> {{ __('Recherches populaires') }}</span></p>
                    <div class="upac-sr-chips">
                        @foreach($popular as $p)
                            <button type="button" class="upac-sr-chip" @click="pick(@js($p))">{{ $p }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="upac-sr-block">
                    <p class="upac-sr-label"><span><i class="ri-flashlight-line"></i> {{ __('Accès rapide') }}</span></p>
                    <div class="upac-sr-quick">
                        <a href="{{ route('admission') }}" data-result><i class="ri-graduation-cap-line"></i><span>{{ __('Admission') }}</span></a>
                        <a href="{{ route('orientation') }}" data-result><i class="ri-compass-3-line"></i><span>{{ __('Trouver ma filière') }}</span></a>
                        <a href="{{ route('events') }}" data-result><i class="ri-calendar-event-line"></i><span>{{ __('Événements') }}</span></a>
                        <a href="{{ route('faq') }}" data-result><i class="ri-question-answer-line"></i><span>{{ __('FAQ') }}</span></a>
                        <a href="{{ route('communiques') }}" data-result><i class="ri-megaphone-line"></i><span>{{ __('Communiqués') }}</span></a>
                        <a href="{{ route('contact') }}" data-result><i class="ri-map-pin-line"></i><span>{{ __('Contact') }}</span></a>
                    </div>
                </div>
            @elseif($limited)
                <div class="upac-sr-empty">
                    <i class="ri-timer-line"></i>
                    <strong>{{ __('Trop de recherches en peu de temps') }}</strong>
                    <p>{{ __('Patientez une minute puis réessayez.') }}</p>
                </div>
            @elseif(! $groups)
                <div class="upac-sr-empty" wire:loading.remove wire:target="q">
                    <i class="ri-search-eye-line"></i>
                    <strong>{{ __('Aucun résultat pour') }} « {{ $q }} »</strong>
                    <p>{{ __('Vérifiez l\'orthographe ou essayez un mot plus simple.') }}</p>
                    <button type="button" class="upac-sr-will" @click="askWill()">
                        @include('partials.will-robot', ['size' => 26])
                        <span>{{ __('Poser la question à Will') }}</span>
                    </button>
                </div>
            @else
                @foreach($groups as $group)
                    <div class="upac-sr-group" wire:key="g-{{ $loop->index }}-{{ md5($q) }}">
                        <p class="upac-sr-label"><span><i class="{{ $group['icon'] }}"></i> {{ $group['label'] }}</span><em>{{ count($group['items']) }}</em></p>
                        @foreach($group['items'] as $item)
                            <a href="{{ $item['url'] }}" class="upac-sr-item" data-result @click="remember()">
                                <span class="upac-sr-item-icon"><i class="{{ $group['icon'] }}"></i></span>
                                <span class="upac-sr-item-body">
                                    <span class="upac-sr-item-title">{!! $hl($item['title']) !!}</span>
                                    @if($item['excerpt'])<span class="upac-sr-item-text">{!! $hl($item['excerpt']) !!}</span>@endif
                                </span>
                                @if($item['meta'])<span class="upac-sr-item-meta">{{ $item['meta'] }}</span>@endif
                                <i class="ri-arrow-right-line upac-sr-item-go" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                @endforeach
                <div class="upac-sr-more">
                    <span>{{ __('Vous ne trouvez pas ?') }}</span>
                    <button type="button" @click="askWill()">@include('partials.will-robot', ['size' => 20]) {{ __('Demandez à Will') }}</button>
                </div>
            @endif
        </div>

        <div class="upac-sr-foot">
            <span><span class="upac-sr-kbd">↑</span><span class="upac-sr-kbd">↓</span> {{ __('naviguer') }}</span>
            <span><span class="upac-sr-kbd">↵</span> {{ __('ouvrir') }}</span>
            <span class="upac-sr-foot-hide"><span class="upac-sr-kbd">Ctrl</span><span class="upac-sr-kbd">K</span> {{ __('rechercher') }}</span>
            @if($count)<strong>{{ $count }} {{ $count > 1 ? __('résultats') : __('résultat') }}</strong>@endif
        </div>
    </div>

    <style>
        html.upac-sr-lock, html.upac-sr-lock body { overflow: hidden !important; }
        html.upac-sr-lock .upac-chat-launcher { opacity: 0 !important; pointer-events: none !important; }
        .upac-sr { position: fixed; inset: 0; z-index: 1250; display: flex; justify-content: center; align-items: flex-start; padding: 8vh 16px 16px; visibility: hidden; pointer-events: none; transition: visibility 0s linear .3s; }
        .upac-sr.is-open { visibility: visible; pointer-events: auto; transition-delay: 0s; }
        .upac-sr-backdrop { position: absolute; inset: 0; background: rgba(0, 18, 33, .6); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); opacity: 0; transition: opacity .3s ease; }
        .upac-sr.is-open .upac-sr-backdrop { opacity: 1; }
        .upac-sr-panel { position: relative; display: flex; flex-direction: column; width: min(720px, 100%); max-height: min(680px, 84vh); border-radius: 22px; background: #fff; box-shadow: 0 40px 90px -20px rgba(0, 18, 33, .6); overflow: hidden; opacity: 0; transform: translateY(-16px) scale(.97); transition: opacity .3s ease, transform .4s cubic-bezier(.22, 1, .36, 1); color: #1d2433; }
        .upac-sr.is-open .upac-sr-panel { opacity: 1; transform: none; }

        .upac-sr-head { display: flex; align-items: center; gap: 12px; padding: 16px 18px; border-bottom: 1px solid #eef1f5; }
        .upac-sr-icon { font-size: 24px; color: var(--upac-blue, #003A65); }
        .upac-sr-spinner { width: 22px; height: 22px; border: 3px solid #e3e9f1; border-top-color: var(--upac-yellow, #FDC72F); border-radius: 50%; animation: upac-sr-spin .7s linear infinite; }
        @keyframes upac-sr-spin { to { transform: rotate(360deg); } }
        .upac-sr-head input { flex: 1; min-width: 0; height: 44px; border: 0; outline: 0; background: none; font-size: 18px; color: #001F38; font-family: inherit; }
        .upac-sr-head input::placeholder { color: #9aa5b5; }
        .upac-sr-head input::-webkit-search-cancel-button { display: none; }
        .upac-sr-clear { border: 0; background: none; color: #b5bfcc; font-size: 20px; cursor: pointer; padding: 0; }
        .upac-sr-clear:hover { color: #6b7587; }
        .upac-sr-close { display: inline-flex; align-items: center; border: 0; background: none; cursor: pointer; padding: 0; color: #6b7587; }
        .upac-sr-close i { display: none; font-size: 24px; }
        .upac-sr-kbd { display: inline-block; min-width: 22px; padding: 2px 6px; margin: 0 2px; border: 1px solid #dde3eb; border-bottom-width: 2px; border-radius: 6px; background: #f7f9fc; font-size: 11px; font-weight: 700; line-height: 1.4; color: #6b7587; text-align: center; font-family: inherit; }

        .upac-sr-body { flex: 1; overflow-y: auto; overscroll-behavior: contain; padding: 8px 10px 14px; }
        .upac-sr-block { padding: 10px 8px 4px; }
        .upac-sr-label { display: flex; align-items: center; justify-content: space-between; margin: 10px 8px 8px; font-size: 11.5px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: #8a94a6; }
        .upac-sr-label i { margin-right: 4px; color: #b9860a; font-size: 14px; vertical-align: -2px; }
        .upac-sr-label em { font-style: normal; padding: 1px 8px; border-radius: 20px; background: #f1f4f8; color: #6b7587; letter-spacing: 0; }
        .upac-sr-label button { border: 0; background: none; padding: 0; color: #0b4a86; font-size: 12px; font-weight: 600; letter-spacing: 0; text-transform: none; cursor: pointer; }
        .upac-sr-chips { display: flex; flex-wrap: wrap; gap: 8px; padding: 0 8px; }
        .upac-sr-chip { display: inline-flex; align-items: center; gap: 6px; padding: 8px 15px; border: 1px solid #e1e6ee; border-radius: 50px; background: #fff; color: #001F38; font-size: 14px; font-weight: 600; cursor: pointer; transition: all .2s ease; }
        .upac-sr-chip:hover { border-color: var(--upac-yellow, #FDC72F); background: #fff8e1; transform: translateY(-1px); }
        .upac-sr-chip.is-recent i { color: #9aa5b5; }
        .upac-sr-quick { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; padding: 0 8px; }
        .upac-sr-quick a { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-radius: 14px; background: #f5f7fb; color: #001F38; font-weight: 600; font-size: 14px; text-decoration: none; transition: all .2s ease; }
        .upac-sr-quick a i { display: grid; place-items: center; flex: none; width: 34px; height: 34px; border-radius: 10px; background: #fff; color: var(--upac-blue, #003A65); font-size: 17px; box-shadow: 0 2px 6px rgba(0, 31, 56, .07); }
        .upac-sr-quick a:hover, .upac-sr-quick a.is-selected { background: var(--upac-navy, #001F38); color: #fff; }
        .upac-sr-quick a:hover i, .upac-sr-quick a.is-selected i { background: var(--upac-yellow, #FDC72F); color: var(--upac-navy, #001F38); }

        .upac-sr-group + .upac-sr-group { margin-top: 4px; border-top: 1px dashed #eef1f5; }
        .upac-sr-item { position: relative; display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 14px; color: inherit; text-decoration: none; transition: background .15s ease; }
        .upac-sr-item::before { content: ''; position: absolute; left: 0; top: 12px; bottom: 12px; width: 3px; border-radius: 3px; background: var(--upac-yellow, #FDC72F); opacity: 0; transition: opacity .15s ease; }
        .upac-sr-item:hover, .upac-sr-item.is-selected { background: #f3f6fb; color: inherit; }
        .upac-sr-item:hover::before, .upac-sr-item.is-selected::before { opacity: 1; }
        .upac-sr-item-icon { display: grid; place-items: center; flex: none; width: 40px; height: 40px; border-radius: 12px; background: #eef3f9; color: var(--upac-blue, #003A65); font-size: 18px; }
        .upac-sr-item.is-selected .upac-sr-item-icon, .upac-sr-item:hover .upac-sr-item-icon { background: var(--upac-navy, #001F38); color: var(--upac-yellow, #FDC72F); }
        .upac-sr-item-body { flex: 1; min-width: 0; display: grid; gap: 2px; }
        .upac-sr-item-title { font-weight: 700; font-size: 15px; color: #001F38; line-height: 1.35; }
        .upac-sr-item-text { font-size: 13px; color: #6b7587; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .upac-sr-item mark { padding: 0 2px; border-radius: 3px; background: #fff0b8; color: inherit; }
        .upac-sr-item-meta { flex: none; max-width: 150px; padding: 3px 10px; border-radius: 30px; background: #f1f4f8; color: #6b7587; font-size: 11.5px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .upac-sr-item-go { flex: none; color: #c3ccd8; font-size: 18px; transition: transform .2s ease, color .2s ease; }
        .upac-sr-item:hover .upac-sr-item-go, .upac-sr-item.is-selected .upac-sr-item-go { color: var(--upac-navy, #001F38); transform: translateX(3px); }

        .upac-sr-empty { display: grid; justify-items: center; gap: 6px; padding: 40px 20px; text-align: center; }
        .upac-sr-empty > i { display: grid; place-items: center; width: 64px; height: 64px; margin-bottom: 6px; border-radius: 50%; background: #f1f4f8; color: #9aa5b5; font-size: 30px; }
        .upac-sr-empty strong { font-size: 17px; color: #001F38; }
        .upac-sr-empty p { margin: 0 0 10px; color: #6b7587; }
        .upac-sr-will, .upac-sr-more button { display: inline-flex; align-items: center; gap: 10px; padding: 9px 18px 9px 10px; border: 0; border-radius: 50px; background: var(--upac-navy, #001F38); color: #fff; font-weight: 700; font-size: 14px; cursor: pointer; transition: transform .2s ease; }
        .upac-sr-will:hover, .upac-sr-more button:hover { transform: translateY(-2px); }
        .upac-sr-more { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 10px; margin: 12px 8px 4px; padding: 14px; border-radius: 16px; background: #f7f9fc; color: #6b7587; font-size: 14px; }
        .upac-sr-more button { padding: 6px 14px 6px 8px; font-size: 13px; }

        .upac-sr-foot { display: flex; align-items: center; gap: 18px; padding: 11px 20px; border-top: 1px solid #eef1f5; background: #fafbfd; font-size: 12px; color: #8a94a6; }
        .upac-sr-foot strong { margin-left: auto; color: #001F38; }

        @media (max-width: 767px) {
            .upac-sr { padding: 0; }
            .upac-sr-panel { width: 100%; max-height: none; height: 100%; border-radius: 0; }
            .upac-sr-head { padding: 12px 14px; padding-top: calc(12px + env(safe-area-inset-top)); }
            .upac-sr-head input { font-size: 16px; }
            .upac-sr-close .upac-sr-kbd { display: none; }
            .upac-sr-close i { display: block; }
            .upac-sr-quick { grid-template-columns: repeat(2, 1fr); }
            .upac-sr-item-meta { display: none; }
            .upac-sr-foot { display: none; }
        }
        @media (prefers-reduced-motion: reduce) { .upac-sr-panel, .upac-sr-backdrop { transition: none; } .upac-sr-spinner { animation-duration: 2s; } }
    </style>
</div>
