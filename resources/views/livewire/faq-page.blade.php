@php
    $phones = $enterprise?->phones() ?? [];
@endphp

<div>
@section('meta_tags')
    <meta name="description" content="Inscriptions, frais, filières, examens, vie étudiante : les réponses aux questions les plus fréquentes sur l'Université Panafricaine du Congo.">
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

<div class="upac-faq" wire:ignore
     x-data="{
        q: '',
        cat: 'all',
        open: null,
        copied: null,
        items: [],
        init() {
            this.items = [...this.$root.querySelectorAll('[data-faq]')].map((el) => ({ id: el.dataset.faq, cat: el.dataset.cat, text: el.dataset.search }));
            const hash = location.hash.match(/^#question-(\d+)$/);
            if (hash) {
                this.open = hash[1];
                this.$nextTick(() => setTimeout(() => this.scrollTo('question-' + hash[1]), 400));
            }
        },
        norm(s) { return (s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim(); },
        get terms() { return this.norm(this.q).split(/\s+/).filter((t) => t.length > 1); },
        visible(id) {
            const item = this.items.find((i) => i.id === String(id));
            if (!item) return false;
            if (this.cat !== 'all' && item.cat !== this.cat && this.terms.length === 0) return false;
            return this.terms.every((t) => item.text.includes(t));
        },
        countIn(cat) { return this.items.filter((i) => i.cat === String(cat) && this.visible(i.id)).length; },
        get results() { return this.items.filter((i) => this.visible(i.id)).length; },
        toggle(id) { this.open = this.open === String(id) ? null : String(id); },
        pick(cat) { this.cat = String(cat); this.q = ''; this.scrollTo('faq-list'); },
        scrollTo(id) { const el = document.getElementById(id); if (el) window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - 130, behavior: 'smooth' }); },
        copy(id) {
            const url = location.origin + location.pathname + '#question-' + id;
            navigator.clipboard?.writeText(url);
            history.replaceState(null, '', '#question-' + id);
            this.copied = String(id);
            setTimeout(() => this.copied = null, 1800);
        },
     }">

    <x-upac-hero
        :kicker="__('Centre d\'aide')"
        :title="__('Des réponses à <em>vos questions</em>')"
        :subtitle="__('Inscriptions, frais, filières, examens, vie sur le campus : trouvez rapidement l\'information dont vous avez besoin.')"
        :image="asset('storage/pages/seed/bibliotheque.jpg')"
        :crumbs="['Foire aux questions']"
        wave="var(--upac-cream)">
        @if($total)
            <label class="upac-faq-search">
                <i class="ri-search-line" aria-hidden="true"></i>
                <input type="search" x-model.debounce.150ms="q" @input="if (q) cat = 'all'" placeholder="{{ __('Rechercher : inscription, frais, horaires…') }}" aria-label="{{ __('Rechercher dans la FAQ') }}">
                <button type="button" x-show="q" x-cloak @click="q = ''" aria-label="{{ __('Effacer') }}"><i class="ri-close-line"></i></button>
            </label>
            <p class="upac-faq-search-hint"><strong>{{ $total }}</strong> réponse{{ $total > 1 ? 's' : '' }} dans <strong>{{ $categories->count() }}</strong> thème{{ $categories->count() > 1 ? 's' : '' }}</p>
        @endif
    </x-upac-hero>

    <main class="upac-faq-body">
        <div class="container">
            @if($categories->isNotEmpty())
                <div class="upac-faq-layout">
                    <!-- Thèmes -->
                    <aside class="upac-faq-side" aria-label="{{ __('Thèmes') }}">
                        <span class="upac-faq-side-title">{{ __('Thèmes') }}</span>
                        <nav class="upac-faq-cats">
                            <button type="button" @click="pick('all')" :class="{ 'is-active': cat === 'all' && !q }">
                                <span class="upac-faq-cat-icon"><i class="ri-apps-2-line" aria-hidden="true"></i></span>
                                <span>{{ __('Toutes les questions') }}</span>
                                <small>{{ $total }}</small>
                            </button>
                            @foreach($categories as $category)
                                <button type="button" @click="pick('{{ $category->id }}')" :class="{ 'is-active': cat === '{{ $category->id }}' && !q }">
                                    <span class="upac-faq-cat-icon"><i class="{{ $category->icon ?: 'ri-question-line' }}" aria-hidden="true"></i></span>
                                    <span>{{ $category->tr('name') }}</span>
                                    <small x-text="q ? countIn('{{ $category->id }}') : {{ $category->faqs->count() }}">{{ $category->faqs->count() }}</small>
                                </button>
                            @endforeach
                        </nav>

                        <div class="upac-faq-side-help">
                            <i class="ri-customer-service-2-line" aria-hidden="true"></i>
                            <strong>{{ __('Pas trouvé votre réponse ?') }}</strong>
                            <p>{{ __('Notre équipe vous répond rapidement.') }}</p>
                            <a href="{{ route('contact') }}">{{ __('Poser ma question') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                        </div>
                    </aside>

                    <!-- Questions -->
                    <div class="upac-faq-main" id="faq-list">
                        <div class="upac-faq-result" x-show="q" x-cloak>
                            <span x-show="results > 0"><strong x-text="results"></strong> {{ __('résultat') }}<span x-show="results > 1">s</span> {{ __('pour «') }} <span x-text="q"></span> »</span>
                            <button type="button" @click="q = ''">{{ __('Effacer la recherche') }}</button>
                        </div>

                        @foreach($categories as $category)
                            <section class="upac-faq-group" x-show="countIn('{{ $category->id }}') > 0" x-transition.opacity.duration.250ms>
                                <h2 class="upac-faq-group-title">
                                    <span class="upac-faq-cat-icon"><i class="{{ $category->icon ?: 'ri-question-line' }}" aria-hidden="true"></i></span>
                                    {{ $category->tr('name') }}
                                </h2>

                                <div class="upac-faq-items">
                                    @foreach($category->faqs as $faq)
                                        <article id="question-{{ $faq->id }}" class="upac-faq-item"
                                                 data-faq="{{ $faq->id }}" data-cat="{{ $category->id }}"
                                                 data-search="{{ $search($faq->tr('question') . ' ' . $plain($faq->tr('answer')) . ' ' . $category->tr('name')) }}"
                                                 x-show="visible({{ $faq->id }})"
                                                 :class="{ 'is-open': open === '{{ $faq->id }}' }">
                                            <h3>
                                                <button type="button" @click="toggle({{ $faq->id }})" :aria-expanded="open === '{{ $faq->id }}'" aria-controls="answer-{{ $faq->id }}">
                                                    <span>{{ $faq->tr('question') }}</span>
                                                    <i class="ri-add-line" aria-hidden="true"></i>
                                                </button>
                                            </h3>
                                            <div class="upac-faq-answer" id="answer-{{ $faq->id }}" role="region">
                                                <div>
                                                    <div class="upac-faq-answer-body">{!! \App\Support\SafeHtml::clean($faq->tr('answer')) !!}</div>
                                                    <div class="upac-faq-answer-foot">
                                                        <button type="button" @click="copy({{ $faq->id }})">
                                                            <i :class="copied === '{{ $faq->id }}' ? 'ri-check-line' : 'ri-link'" aria-hidden="true"></i>
                                                            <span x-text="copied === '{{ $faq->id }}' ? 'Lien copié' : 'Copier le lien'">{{ __('Copier le lien') }}</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        @endforeach

                        <div class="upac-faq-empty" x-show="results === 0" x-cloak>
                            <span><i class="ri-question-answer-line" aria-hidden="true"></i></span>
                            <h3>{{ __('Aucune réponse pour «') }} <span x-text="q"></span> »</h3>
                            <p>{{ __('Essayez un autre mot-clé, ou posez-nous directement votre question.') }}</p>
                            <div>
                                <button type="button" @click="q = ''" class="upac-faq-btn is-ghost">{{ __('Voir toutes les questions') }}</button>
                                <a href="{{ route('contact') }}" class="upac-faq-btn">{{ __('Poser ma question') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="upac-faq-empty">
                    <span><i class="ri-question-answer-line" aria-hidden="true"></i></span>
                    <h3>{{ __('La FAQ arrive bientôt') }}</h3>
                    <p>{{ __('En attendant, notre équipe répond à toutes vos questions.') }}</p>
                    <div><a href="{{ route('contact') }}" class="upac-faq-btn">{{ __('Nous contacter') }}</a></div>
                </div>
            @endif

            <!-- Toujours une question ? -->
            <section class="upac-faq-cta" aria-label="{{ __('Nous contacter') }}">
                <div class="upac-faq-cta-text">
                    <span class="upac-faq-cta-kicker">{{ __('Toujours une question ?') }}</span>
                    <h2>{{ __('Parlons-en') }} <em>{{ __('directement') }}</em></h2>
                    <p>{{ __('Le Service des Admissions et le secrétariat vous accompagnent du lundi au samedi.') }}</p>
                </div>
                <div class="upac-faq-cta-cards">
                    <a href="{{ route('contact') }}" class="upac-faq-cta-card">
                        <i class="ri-mail-send-line" aria-hidden="true"></i>
                        <strong>{{ __('Écrivez-nous') }}</strong>
                        <small>{{ $enterprise?->email ?: 'Formulaire de contact' }}</small>
                    </a>
                    @if($phones)
                        <a href="{{ $enterprise->telLink($phones[0]) }}" class="upac-faq-cta-card">
                            <i class="ri-phone-line" aria-hidden="true"></i>
                            <strong>{{ __('Appelez-nous') }}</strong>
                            <small>{{ $phones[0] }}</small>
                        </a>
                    @endif
                    <a href="{{ route('admission') }}" class="upac-faq-cta-card is-yellow">
                        <i class="ri-graduation-cap-line" aria-hidden="true"></i>
                        <strong>{{ __('Déposer mon dossier') }}</strong>
                        <small>{{ __('Candidature 100 % en ligne') }}</small>
                    </a>
                </div>
            </section>
        </div>
    </main>
</div>

<style>
    [x-cloak] { display: none !important; }
    .upac-faq { --blue: var(--rs-theme-blue, var(--upac-blue)); --yellow: var(--rs-theme-yellow, var(--upac-yellow)); --navy: var(--upac-navy); --ink: var(--rs-title-tertiary, var(--upac-ink)); --muted: var(--upac-muted); --cream: var(--upac-cream); }

    /* Recherche dans l'en-tête */
    .upac-faq-search { position: relative; display: block; max-width: 640px; }
    .upac-faq-search > i { position: absolute; left: 24px; top: 50%; transform: translateY(-50%); color: var(--blue); font-size: 22px; pointer-events: none; }
    .upac-faq-search input { width: 100%; height: 66px; padding: 0 60px 0 60px; border: 0; border-radius: 40px; background: #fff; font-size: 17px; color: var(--ink); box-shadow: 0 30px 60px -30px rgba(0,0,0,.6); transition: box-shadow .25s; }
    .upac-faq-search input:focus { outline: none; box-shadow: 0 0 0 5px rgba(253,199,47,.5), 0 30px 60px -30px rgba(0,0,0,.6); }
    .upac-faq-search input::-webkit-search-cancel-button { display: none; }
    .upac-faq-search button { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); display: grid; place-items: center; width: 38px; height: 38px; border: 0; border-radius: 50%; background: var(--cream); color: var(--blue); font-size: 18px; }
    .upac-faq-search-hint { margin: 14px 0 0 24px; font-size: 14px; color: rgba(255,255,255,.7); }
    .upac-faq-search-hint strong { color: var(--yellow); }

    /* Mise en page */
    .upac-faq-body { padding: 70px 0 110px; background: var(--cream); }
    .upac-faq-layout { display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: start; }

    .upac-faq-side { position: sticky; top: 110px; }
    .upac-faq-side-title { display: block; margin: 0 0 12px 6px; font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); }
    .upac-faq-cats { display: grid; gap: 6px; padding: 10px; border-radius: 24px; background: #fff; box-shadow: 0 24px 50px -40px rgba(0,31,56,.5); }
    .upac-faq-cats button { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px 12px; border: 0; border-radius: 16px; background: none; text-align: left; color: var(--ink); font-weight: 600; font-size: 15px; transition: background-color .25s, color .25s; }
    .upac-faq-cats button:hover { background: var(--cream); }
    .upac-faq-cats button small { margin-left: auto; min-width: 28px; padding: 2px 8px; border-radius: 20px; background: var(--cream); text-align: center; font-size: 12.5px; font-weight: 700; color: var(--blue); }
    .upac-faq-cats button.is-active { background: var(--blue); color: #fff; }
    .upac-faq-cats button.is-active small { background: var(--yellow); color: var(--navy); }
    .upac-faq-cat-icon { flex: none; display: inline-grid; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: rgba(0,58,101,.07); color: var(--blue); font-size: 19px; transition: background-color .25s, color .25s; }
    .upac-faq-cats button.is-active .upac-faq-cat-icon { background: rgba(255,255,255,.12); color: var(--yellow); }

    .upac-faq-side-help { margin-top: 18px; padding: 24px; border-radius: 24px; background: linear-gradient(140deg, var(--navy), var(--blue)); color: #fff; }
    .upac-faq-side-help > i { display: inline-grid; place-items: center; width: 46px; height: 46px; margin-bottom: 12px; border-radius: 14px; background: var(--yellow); color: var(--navy); font-size: 22px; }
    .upac-faq-side-help strong { display: block; font-size: 17px; }
    .upac-faq-side-help p { margin: 4px 0 14px; color: rgba(255,255,255,.7); font-size: 14px; }
    .upac-faq-side-help a { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: var(--yellow); }

    /* Questions */
    .upac-faq-result { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 22px; font-size: 15px; color: var(--muted); }
    .upac-faq-result strong { color: var(--ink); }
    .upac-faq-result button { border: 0; background: none; padding: 0; font-weight: 700; color: var(--blue); border-bottom: 2px solid var(--yellow); }
    .upac-faq-group + .upac-faq-group { margin-top: 44px; }
    .upac-faq-group-title { display: flex; align-items: center; gap: 12px; margin: 0 0 18px; font-size: clamp(21px, 2vw, 26px); color: var(--ink); scroll-margin-top: 130px; }
    .upac-faq-items { display: grid; gap: 12px; }
    .upac-faq-item { border-radius: 20px; background: #fff; border: 1px solid transparent; scroll-margin-top: 130px; transition: border-color .3s, box-shadow .3s; }
    .upac-faq-item:hover { border-color: rgba(0,58,101,.12); }
    .upac-faq-item.is-open { border-color: rgba(0,58,101,.15); box-shadow: 0 26px 50px -38px rgba(0,31,56,.6); }
    .upac-faq-item h3 { margin: 0; }
    .upac-faq-item h3 button { display: flex; align-items: center; gap: 18px; width: 100%; padding: 22px 24px; border: 0; background: none; text-align: left; font-family: inherit; font-size: 17px; font-weight: 700; line-height: 1.45; color: var(--ink); }
    .upac-faq-item h3 button i { flex: none; margin-left: auto; display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: var(--cream); color: var(--blue); font-size: 20px; transition: transform .4s cubic-bezier(.2,.8,.2,1), background-color .3s, color .3s; }
    .upac-faq-item.is-open h3 button { color: var(--blue); }
    .upac-faq-item.is-open h3 button i { transform: rotate(135deg); background: var(--blue); color: var(--yellow); }
    /* Ouverture fluide (hauteur automatique animée) */
    .upac-faq-answer { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .45s cubic-bezier(.2,.8,.2,1); }
    .upac-faq-item.is-open .upac-faq-answer { grid-template-rows: 1fr; }
    .upac-faq-answer > div { overflow: hidden; }
    .upac-faq-answer-body { margin: 0 24px; padding: 4px 0 6px 18px; border-left: 3px solid var(--yellow); color: #3c4a5c; font-size: 16px; line-height: 1.75; }
    .upac-faq-answer-body p:last-child { margin-bottom: 0; }
    .upac-faq-answer-body a { font-weight: 600; color: var(--blue); text-decoration: underline; }
    .upac-faq-answer-body ul, .upac-faq-answer-body ol { padding-left: 20px; }
    .upac-faq-answer-body li { list-style: disc; }
    .upac-faq-answer-foot { display: flex; justify-content: flex-end; padding: 14px 24px 18px; }
    .upac-faq-answer-foot button { display: inline-flex; align-items: center; gap: 6px; border: 0; background: none; padding: 0; color: var(--muted); font-size: 13px; font-weight: 600; }
    .upac-faq-answer-foot button:hover { color: var(--blue); }

    .upac-faq-empty { padding: 60px 24px; border-radius: 28px; background: #fff; text-align: center; border: 1.5px dashed rgba(0,31,56,.14); }
    .upac-faq-empty > span { display: inline-grid; place-items: center; width: 86px; height: 86px; margin-bottom: 18px; border-radius: 50%; background: var(--cream); color: var(--blue); font-size: 38px; }
    .upac-faq-empty h3 { margin: 0 0 8px; font-size: 23px; color: var(--ink); }
    .upac-faq-empty p { margin: 0 auto 22px; max-width: 460px; color: var(--muted); }
    .upac-faq-empty > div { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
    .upac-faq-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 24px; border: 0; border-radius: 50px; background: var(--blue); color: #fff; font-weight: 700; transition: background-color .3s, color .3s; }
    .upac-faq-btn:hover { background: var(--yellow); color: var(--navy); }
    .upac-faq-btn.is-ghost { background: var(--cream); color: var(--blue); }

    /* Contact */
    .upac-faq-cta { display: grid; grid-template-columns: 1fr 1.4fr; align-items: center; gap: 40px; margin-top: 80px; padding: 50px; border-radius: 32px; background: radial-gradient(700px 360px at 100% 0%, rgba(253,199,47,.2), transparent 60%), linear-gradient(130deg, var(--navy), var(--blue)); color: #fff; }
    .upac-faq-cta-kicker { font-size: 12.5px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--yellow); }
    .upac-faq-cta h2 { margin: 10px 0; font-size: clamp(28px, 3.2vw, 40px); color: #fff; }
    .upac-faq-cta h2 em { color: var(--yellow); }
    .upac-faq-cta p { margin: 0; color: rgba(255,255,255,.72); }
    .upac-faq-cta-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; }
    .upac-faq-cta-card { display: flex; flex-direction: column; gap: 4px; padding: 22px; border-radius: 22px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); color: #fff; transition: transform .35s cubic-bezier(.2,.8,.2,1), background-color .3s; }
    .upac-faq-cta-card:hover { transform: translateY(-5px); background: rgba(255,255,255,.14); color: #fff; }
    .upac-faq-cta-card i { margin-bottom: 10px; font-size: 26px; color: var(--yellow); }
    .upac-faq-cta-card strong { font-size: 16.5px; }
    .upac-faq-cta-card small { color: rgba(255,255,255,.7); font-size: 13.5px; word-break: break-word; }
    .upac-faq-cta-card.is-yellow { background: var(--yellow); border-color: var(--yellow); color: var(--navy); }
    .upac-faq-cta-card.is-yellow i { color: var(--navy); }
    .upac-faq-cta-card.is-yellow small { color: rgba(0,31,56,.7); }
    .upac-faq-cta-card.is-yellow:hover { background: #fff; color: var(--navy); }

    .upac-faq-main, .upac-faq-answer-body { min-width: 0; overflow-wrap: anywhere; }
    .upac-faq-answer-body img, .upac-faq-answer-body iframe, .upac-faq-answer-body table { max-width: 100%; }
    @media (max-width: 991px) {
        .upac-faq-layout { grid-template-columns: 1fr; gap: 26px; }
        .upac-faq-layout > * { min-width: 0; }
        .upac-faq-side { width: 100%; max-width: 100%; }
        .upac-faq-side { position: static; }
        .upac-faq-cats { display: flex; overflow-x: auto; scrollbar-width: none; padding: 8px; }
        .upac-faq-cats::-webkit-scrollbar { display: none; }
        .upac-faq-cats button { flex: none; width: auto; padding: 8px 14px 8px 8px; }
        .upac-faq-side-help { display: none; }
        .upac-faq-cta { grid-template-columns: 1fr; padding: 36px 26px; }
    }
    @media (max-width: 575px) {
        .upac-faq-search input { height: 58px; padding: 0 52px; font-size: 15.5px; }
        .upac-faq-search > i { left: 20px; }
        .upac-faq-body { padding: 44px 0 80px; }
        .upac-faq-item h3 button { padding: 18px; font-size: 16px; gap: 12px; }
        .upac-faq-answer-body { margin: 0 18px; font-size: 15px; }
        .upac-faq-answer-foot { padding: 12px 18px 16px; }
        .upac-faq-cta { margin-top: 56px; border-radius: 24px; }
    }
</style>
</div>
