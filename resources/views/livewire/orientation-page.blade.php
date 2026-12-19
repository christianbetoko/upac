<div>
@section('meta_tags')
    <meta name="description" content="{{ __('Quiz d\'orientation de l\'Université Panafricaine du Congo : répondez à 8 questions et découvrez les filières qui vous correspondent.') }}">
    <meta property="og:title" content="{{ __('Quelle filière est faite pour moi ? – Quiz d\'orientation UPAC') }}">
    <meta property="og:description" content="{{ __('8 questions, 2 minutes : découvrez les filières de l\'UPAC qui vous correspondent.') }}">
    <meta property="og:image" content="{{ asset('storage/pages/seed/amphitheatre.jpg') }}">
@endsection

<x-upac-hero
    :kicker="__('Orientation')"
    :title="__('Quelle filière est <em>faite pour moi</em> ?')"
    :subtitle="__('Répondez à 8 questions rapides et découvrez les filières de l\'UPAC qui correspondent le mieux à vos goûts et à votre projet.')"
    :image="asset('storage/pages/seed/amphitheatre.jpg')"
    :crumbs="[__('Quiz d\'orientation')]" />

<section class="upac-quiz" wire:ignore
    x-data="{
            questions: @js($questions),
            max: @js($max),
            departments: @js($departments),
            profiles: @js($profiles),
            levels: @js($levels),
            texts: @js($texts),
            step: 0,
            answers: [],
            phase: 'questions',
            resultId: null,
            mail: { email: '', status: 'idle', message: '' },
            reduce: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

            get current() { return this.questions[this.step] },
            chosen(step = this.step) { return this.answers[step] || [] },
            isChosen(i) { return this.chosen().includes(i) },
            isFull() { return this.current.multi > 1 && this.chosen().length >= this.current.multi },

            choose(i) {
                const q = this.current;
                if (q.multi > 1) {
                    const list = [...this.chosen()];
                    const at = list.indexOf(i);
                    if (at >= 0) list.splice(at, 1);
                    else if (list.length < q.multi) list.push(i);
                    this.answers[this.step] = list;
                    this.answers = [...this.answers];
                    return;
                }
                this.answers[this.step] = [i];
                this.answers = [...this.answers];
                setTimeout(() => this.next(), 200);
            },
            next() {
                if (!this.chosen().length) return;
                if (this.step < this.questions.length - 1) { this.step++; this.scrollTop(); return; }
                this.finish();
            },
            back() { if (this.step > 0) this.step-- },
            key(e) {
                if (this.phase !== 'questions' || e.ctrlKey || e.metaKey || e.altKey || ['INPUT', 'TEXTAREA'].includes(e.target.tagName)) return;
                const i = e.key.toUpperCase().charCodeAt(0) - 65;
                if (e.key.length === 1 && i >= 0 && i < this.current.options.length) { e.preventDefault(); this.choose(i); }
                else if (e.key === 'Enter' && this.current.multi > 1) { e.preventDefault(); this.next(); }
                else if (e.key === 'Backspace') { e.preventDefault(); this.back(); }
            },
            scrollTop() { this.$nextTick(() => this.$refs.top?.scrollIntoView({ behavior: this.reduce ? 'auto' : 'smooth', block: 'start' })) },

            finish() {
                this.phase = 'analysing';
                this.scrollTop();
                this.$wire.record(this.answers).then(id => { this.resultId = id || null; }).catch(() => {});
                setTimeout(() => { this.phase = 'results'; this.$nextTick(() => this.confetti()); }, this.reduce ? 200 : 1400);
            },
            restart() {
                this.step = 0; this.answers = []; this.phase = 'questions'; this.resultId = null;
                this.mail = { email: this.mail.email, status: 'idle', message: '' };
                this.scrollTop();
            },

            get works() {
                const i = this.questions.findIndex(q => q.key === 'work');
                return i >= 0 && this.chosen(i)[0] === 0;
            },
            get all() {
                const score = {}, reasons = {};
                this.questions.forEach((q, qi) => this.chosen(qi).forEach(a => {
                    const option = q.options[a];
                    Object.entries(option?.points || {}).forEach(([slug, p]) => {
                        score[slug] = (score[slug] || 0) + p;
                        if (p >= 2) (reasons[slug] = reasons[slug] || []).includes(option.label) || reasons[slug].push(option.label);
                    });
                }));
                return Object.keys(this.departments)
                    .filter(slug => this.max[slug])
                    .map(slug => {
                        const s = score[slug] || 0;
                        const ratio = s / (this.max[slug] || 1);
                        return { slug, score: s, ratio, level: ratio >= 0.6 ? 'high' : (ratio >= 0.35 ? 'mid' : 'low'), reasons: (reasons[slug] || []).slice(0, 3), ...this.departments[slug] };
                    })
                    .sort((a, b) => (b.ratio - a.ratio) || (b.score - a.score) || a.slug.localeCompare(b.slug));
            },
            get top() { return this.all[0] || null },
            get others() { return this.all.slice(1, 3) },

            sendMail() {
                if (!this.mail.email || this.mail.status === 'sending') return;
                this.mail.status = 'sending'; this.mail.message = '';
                this.$wire.sendResults(this.mail.email, this.answers, this.resultId)
                    .then(r => { this.mail.status = r?.ok ? 'sent' : 'error'; this.mail.message = r?.message || this.texts.mailError; })
                    .catch(() => { this.mail.status = 'error'; this.mail.message = this.texts.mailError; });
            },
            share() {
                const text = this.texts.share.replace(':filiere', this.top?.name || '');
                if (navigator.share) navigator.share({ title: this.texts.shareTitle, text, url: location.href }).catch(() => {});
                else window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(location.href), '_blank', 'noopener');
            },

            // Petite pluie de confettis aux couleurs de l'UPAC (désactivée si l'utilisateur limite les animations)
            confetti() {
                const canvas = this.$refs.confetti;
                if (!canvas || this.reduce) return;
                const ctx = canvas.getContext('2d'), dpr = window.devicePixelRatio || 1;
                const w = canvas.offsetWidth, h = canvas.offsetHeight;
                canvas.width = w * dpr; canvas.height = h * dpr; ctx.scale(dpr, dpr);
                const colors = ['#FDC72F', '#003A65', '#0B5A94', '#E63946', '#ffffff'];
                const parts = Array.from({ length: 110 }, () => ({
                    x: w / 2 + (Math.random() - .5) * 120, y: 80, r: 4 + Math.random() * 5,
                    vx: (Math.random() - .5) * 11, vy: -6 - Math.random() * 7, rot: Math.random() * 6, vr: (Math.random() - .5) * .3,
                    c: colors[Math.floor(Math.random() * colors.length)],
                }));
                let frame = 0;
                const tick = () => {
                    ctx.clearRect(0, 0, w, h);
                    parts.forEach(p => {
                        p.vy += .25; p.vx *= .99; p.x += p.vx; p.y += p.vy; p.rot += p.vr;
                        ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.rot); ctx.fillStyle = p.c;
                        ctx.globalAlpha = Math.max(0, 1 - frame / 150);
                        ctx.fillRect(-p.r / 2, -p.r / 2, p.r, p.r * .6); ctx.restore();
                    });
                    if (++frame < 150) requestAnimationFrame(tick); else ctx.clearRect(0, 0, w, h);
                };
                requestAnimationFrame(tick);
            },
    }"
    @keydown.window="key($event)">
    <div class="container" x-ref="top">
        <div class="upac-quiz-card" :class="{ 'is-results': phase === 'results' }">

            {{-- ============ QUESTIONS ============ --}}
            <template x-if="phase === 'questions'">
                <div>
                    <div class="upac-quiz-steps" aria-hidden="true">
                        <template x-for="(q, i) in questions" :key="i">
                            <span :class="{ 'is-done': i < step, 'is-current': i === step }"></span>
                        </template>
                    </div>
                    <div class="upac-quiz-meta">
                        <span>{{ __('Question') }} <strong x-text="step + 1"></strong> {{ __('sur') }} <span x-text="questions.length"></span></span>
                        <button type="button" class="upac-quiz-back" x-show="step > 0" @click="back()"><i class="ri-arrow-left-line" aria-hidden="true"></i> {{ __('Précédente') }}</button>
                    </div>
                    <template x-for="s in [step]" :key="s">
                    <div class="upac-quiz-qwrap upac-quiz-in">
                        <h2 class="upac-quiz-q" x-text="current.q"></h2>
                        <p class="upac-quiz-hint" x-show="current.multi > 1">
                            <i class="ri-checkbox-multiple-line" aria-hidden="true"></i>
                            <span x-text="texts.multi.replace(':n', current.multi)"></span>
                        </p>
                        <div class="upac-quiz-options" role="group" :aria-label="current.q">
                            <template x-for="(option, i) in current.options" :key="step + '-' + i">
                                <button type="button" class="upac-quiz-option" :class="{ 'is-selected': isChosen(i), 'is-disabled': isFull() && !isChosen(i) }"
                                        :aria-pressed="isChosen(i)" @click="choose(i)">
                                    <span class="upac-quiz-letter" x-text="String.fromCharCode(65 + i)"></span>
                                    <span class="upac-quiz-label" x-text="option.label"></span>
                                    <i class="ri-check-line upac-quiz-tick" aria-hidden="true"></i>
                                </button>
                            </template>
                        </div>
                        <div class="upac-quiz-next" x-show="current.multi > 1">
                            <button type="button" class="upac-quiz-btn" :disabled="chosen().length === 0" @click="next()">
                                <span x-text="step === questions.length - 1 ? texts.see : texts.next"></span> <i class="ri-arrow-right-line" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    </template>
                    <p class="upac-quiz-keys"><i class="ri-keyboard-line" aria-hidden="true"></i> {{ __('Astuce : répondez avec les touches A, B, C… de votre clavier.') }}</p>
                </div>
            </template>

            {{-- ============ ANALYSE ============ --}}
            <template x-if="phase === 'analysing'">
                <div class="upac-quiz-analysing" role="status">
                    <div class="upac-quiz-orbit"><span></span><span></span><span></span><i class="ri-compass-3-line" aria-hidden="true"></i></div>
                    <strong>{{ __('Analyse de vos réponses…') }}</strong>
                    <small>{{ __('Nous comparons votre profil aux 8 filières de l\'UPAC.') }}</small>
                </div>
            </template>

            {{-- ============ RÉSULTAT ============ --}}
            <template x-if="phase === 'results' && top">
                <div class="upac-quiz-results">
                    <canvas class="upac-quiz-confetti" x-ref="confetti" aria-hidden="true"></canvas>

                    <span class="upac-quiz-kicker">{{ __('Votre résultat') }}</span>

                    {{-- Profil et meilleure filière --}}
                    <article class="upac-quiz-hero">
                        <div class="upac-quiz-hero-media" :style="top.image ? 'background-image:url(' + top.image + ')' : ''">
                            <span class="upac-quiz-badge" :class="'is-' + top.level" x-text="levels[top.level]"></span>
                        </div>
                        <div class="upac-quiz-hero-body">
                            <span class="upac-quiz-profile-label">{{ __('Votre profil') }}</span>
                            <h2 class="upac-quiz-profile" x-text="profiles[top.slug]?.[0]"></h2>
                            <p class="upac-quiz-profile-text" x-text="profiles[top.slug]?.[1]"></p>
                            <div class="upac-quiz-best">
                                <span>{{ __('La filière faite pour vous') }}</span>
                                <strong x-text="top.name"></strong>
                            </div>
                            <template x-if="top.reasons.length">
                                <div class="upac-quiz-why">
                                    <span>{{ __('Pourquoi ? Vous avez choisi :') }}</span>
                                    <ul><template x-for="r in top.reasons" :key="r"><li><i class="ri-check-line" aria-hidden="true"></i> <span x-text="r"></span></li></template></ul>
                                </div>
                            </template>
                            <div class="upac-quiz-hero-actions">
                                <a :href="top.apply" class="upac-quiz-btn">{{ __('Candidater dans cette filière') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                                <a :href="top.url" class="upac-quiz-btn is-ghost">{{ __('Découvrir la filière') }}</a>
                            </div>
                        </div>
                    </article>

                    {{-- Autres pistes --}}
                    <template x-if="others.length">
                        <div>
                            <h3 class="upac-quiz-h3">{{ __('À explorer aussi') }}</h3>
                            <div class="upac-quiz-others">
                                <template x-for="r in others" :key="r.slug">
                                    <a :href="r.url" class="upac-quiz-other">
                                        <span class="upac-quiz-badge is-small" :class="'is-' + r.level" x-text="levels[r.level]"></span>
                                        <strong x-text="r.name"></strong>
                                        <small x-text="profiles[r.slug]?.[0]"></small>
                                        <span class="upac-quiz-link">{{ __('Découvrir la filière') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Profil complet --}}
                    <details class="upac-quiz-full">
                        <summary><i class="ri-bar-chart-horizontal-line" aria-hidden="true"></i> {{ __('Voir votre affinité avec les 8 filières') }}</summary>
                        <ul>
                            <template x-for="r in all" :key="r.slug">
                                <li>
                                    <span class="upac-quiz-full-name" x-text="r.name"></span>
                                    <span class="upac-quiz-full-bar"><span :class="'is-' + r.level" :style="'width:' + Math.max(4, Math.round(r.ratio * 100)) + '%'"></span></span>
                                    <span class="upac-quiz-full-level" x-text="levels[r.level]"></span>
                                </li>
                            </template>
                        </ul>
                    </details>

                    <div class="upac-quiz-note" x-show="works">
                        <i class="ri-moon-clear-line" aria-hidden="true"></i>
                        <p><strong>{{ __('Vous travaillez ?') }}</strong> {{ __('L\'UPAC organise aussi des') }} <strong>{{ __('cours du soir') }}</strong> {{ __(': vous pouvez étudier à votre rythme, avec le même niveau d\'exigence.') }}</p>
                    </div>

                    {{-- Résultat par e-mail --}}
                    <form class="upac-quiz-mail" @submit.prevent="sendMail()">
                        <div>
                            <strong><i class="ri-mail-send-line" aria-hidden="true"></i> {{ __('Recevoir mon résultat par e-mail') }}</strong>
                            <small>{{ __('Pour le relire plus tard ou le montrer à vos parents. Votre adresse sert uniquement à cet envoi.') }}</small>
                        </div>
                        <template x-if="mail.status !== 'sent'">
                            <div class="upac-quiz-mail-row">
                                <input type="email" x-model="mail.email" required maxlength="190" autocomplete="email" placeholder="{{ __('votre.adresse@email.com') }}" aria-label="{{ __('Adresse e-mail') }}">
                                <button type="submit" class="upac-quiz-btn" :disabled="mail.status === 'sending'">
                                    <span x-show="mail.status !== 'sending'">{{ __('Envoyer') }}</span>
                                    <span x-show="mail.status === 'sending'">{{ __('Envoi…') }}</span>
                                </button>
                            </div>
                        </template>
                        <p class="upac-quiz-mail-msg" :class="'is-' + mail.status" x-show="mail.message" x-text="mail.message" role="status"></p>
                    </form>

                    <p class="upac-quiz-intro">{{ __('Ce quiz donne une première piste : prenez le temps de découvrir chaque filière, et n\'hésitez pas à en parler avec nos équipes.') }}</p>

                    <div class="upac-quiz-actions">
                        <button type="button" class="upac-quiz-btn is-ghost" @click="share()"><i class="ri-share-forward-line" aria-hidden="true"></i> {{ __('Partager') }}</button>
                        <button type="button" class="upac-quiz-btn is-ghost" @click="restart()"><i class="ri-restart-line" aria-hidden="true"></i> {{ __('Recommencer') }}</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>


<style>
    .upac-quiz { padding: 10px 0 100px; background: var(--upac-cream, #faf7f0); }
    .upac-quiz-card { max-width: 860px; margin: -60px auto 0; position: relative; z-index: 2; padding: 44px 48px; border-radius: 26px; background: #fff; box-shadow: 0 30px 60px -30px rgba(0, 31, 56, .35); transition: max-width .4s ease; }
    .upac-quiz-card.is-results { max-width: 960px; }

    /* Questions */
    .upac-quiz-steps { display: grid; grid-auto-flow: column; gap: 6px; }
    .upac-quiz-steps span { height: 7px; border-radius: 7px; background: #edf1f7; transition: background .3s; }
    .upac-quiz-steps span.is-done { background: var(--upac-navy, #001F38); }
    .upac-quiz-steps span.is-current { background: var(--upac-yellow, #f5b81c); }
    .upac-quiz-meta { display: flex; justify-content: space-between; align-items: center; margin: 14px 0 22px; color: #6b7587; font-size: 14px; }
    .upac-quiz-back { border: 0; background: none; color: var(--upac-navy, #001F38); font-weight: 600; font-size: 14px; cursor: pointer; }
    .upac-quiz-q { margin: 0 0 8px; font-size: 27px; line-height: 1.3; color: var(--upac-navy, #001F38); }
    .upac-quiz-hint { display: inline-flex; align-items: center; gap: 8px; margin: 4px 0 0; padding: 6px 12px; border-radius: 30px; background: #fff6dd; color: #8a6406; font-size: 14px; font-weight: 600; }
    .upac-quiz-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 20px; }
    .upac-quiz-option { position: relative; display: flex; align-items: center; gap: 14px; width: 100%; padding: 16px 44px 16px 16px; border: 2px solid #e3e8f0; border-radius: 16px; background: #fff; color: #1d2433; font-size: 15.5px; font-weight: 500; line-height: 1.35; text-align: left; cursor: pointer; transition: border-color .2s, background .2s, transform .2s, opacity .2s; }
    .upac-quiz-option:hover { border-color: var(--upac-yellow, #f5b81c); background: #fffaf0; transform: translateY(-2px); }
    .upac-quiz-option.is-selected { border-color: var(--upac-navy, #001F38); background: #f1f5fb; }
    .upac-quiz-option.is-disabled { opacity: .5; }
    .upac-quiz-letter { flex: none; display: inline-grid; place-items: center; width: 34px; height: 34px; border-radius: 10px; background: #f1f4f9; color: var(--upac-navy, #001F38); font-weight: 700; transition: background .2s, color .2s; }
    .upac-quiz-option:hover .upac-quiz-letter { background: var(--upac-yellow, #f5b81c); }
    .upac-quiz-option.is-selected .upac-quiz-letter { background: var(--upac-navy, #001F38); color: #fff; }
    .upac-quiz-tick { position: absolute; right: 16px; top: 50%; transform: translateY(-50%) scale(0); font-size: 20px; color: var(--upac-navy, #001F38); transition: transform .2s; }
    .upac-quiz-option.is-selected .upac-quiz-tick { transform: translateY(-50%) scale(1); }
    .upac-quiz-next { display: flex; justify-content: flex-end; margin-top: 20px; }
    .upac-quiz-keys { margin: 22px 0 0; color: #98a1b2; font-size: 13px; text-align: center; }
    .upac-quiz-in { animation: upacQuizIn .35s ease both; }
    @keyframes upacQuizIn { from { opacity: 0; transform: translateX(18px); } to { opacity: 1; transform: none; } }

    /* Analyse */
    .upac-quiz-analysing { display: grid; justify-items: center; gap: 8px; padding: 60px 0; text-align: center; color: var(--upac-navy, #001F38); }
    .upac-quiz-analysing small { color: #6b7587; }
    .upac-quiz-orbit { position: relative; width: 110px; height: 110px; margin-bottom: 14px; display: grid; place-items: center; }
    .upac-quiz-orbit i { font-size: 40px; color: var(--upac-navy, #001F38); animation: upacQuizSpin 2.4s linear infinite; }
    .upac-quiz-orbit span { position: absolute; inset: 0; border: 3px solid transparent; border-top-color: var(--upac-yellow, #f5b81c); border-radius: 50%; animation: upacQuizSpin 1.1s linear infinite; }
    .upac-quiz-orbit span:nth-child(2) { inset: 12px; border-top-color: #0b5a94; animation-duration: 1.6s; animation-direction: reverse; }
    .upac-quiz-orbit span:nth-child(3) { inset: 24px; border-top-color: #e63946; animation-duration: 2.1s; }
    @keyframes upacQuizSpin { to { transform: rotate(360deg); } }

    /* Résultat */
    .upac-quiz-results { position: relative; }
    .upac-quiz-confetti { position: absolute; inset: -40px -48px auto; width: calc(100% + 96px); height: 520px; pointer-events: none; z-index: 3; }
    .upac-quiz-kicker { color: #b9860a; font-weight: 700; font-size: 13px; letter-spacing: 1.4px; text-transform: uppercase; }
    .upac-quiz-hero { display: grid; grid-template-columns: 300px 1fr; margin-top: 12px; border-radius: 22px; overflow: hidden; background: linear-gradient(135deg, #001f38, #0b4a86); color: #fff; box-shadow: 0 24px 50px -24px rgba(0, 31, 56, .6); animation: upacQuizPop .6s cubic-bezier(.2, .8, .2, 1.2) both; }
    @keyframes upacQuizPop { from { opacity: 0; transform: scale(.94) translateY(12px); } to { opacity: 1; transform: none; } }
    .upac-quiz-hero-media { position: relative; min-height: 260px; background: #0b4a86 url('{{ asset('storage/pages/seed/amphitheatre.jpg') }}') center/cover; }
    .upac-quiz-hero-media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, transparent 50%, rgba(0, 31, 56, .65)); }
    .upac-quiz-hero-media .upac-quiz-badge { position: absolute; left: 16px; top: 16px; z-index: 1; }
    .upac-quiz-hero-body { padding: 30px 32px; }
    .upac-quiz-profile-label { color: var(--upac-yellow, #f5b81c); font-size: 12.5px; font-weight: 700; letter-spacing: 1.3px; text-transform: uppercase; }
    .upac-quiz-profile { margin: 6px 0 8px; color: #fff; font-size: 30px; line-height: 1.15; }
    .upac-quiz-profile-text { margin: 0 0 18px; color: rgba(255, 255, 255, .85); }
    .upac-quiz-best { display: grid; gap: 2px; padding: 14px 16px; border-radius: 14px; background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .18); }
    .upac-quiz-best span { font-size: 13px; color: rgba(255, 255, 255, .75); }
    .upac-quiz-best strong { font-size: 21px; color: #fff; }
    .upac-quiz-why { margin-top: 16px; }
    .upac-quiz-why > span { font-size: 13.5px; color: rgba(255, 255, 255, .75); }
    .upac-quiz-why ul { list-style: none; margin: 6px 0 0; padding: 0; display: grid; gap: 4px; }
    .upac-quiz-why li { display: flex; gap: 8px; font-size: 14.5px; }
    .upac-quiz-why li i { color: var(--upac-yellow, #f5b81c); }
    .upac-quiz-hero-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
    .upac-quiz-hero .upac-quiz-btn.is-ghost { background: transparent; color: #fff; border-color: rgba(255, 255, 255, .4); }
    .upac-quiz-hero .upac-quiz-btn.is-ghost:hover { background: #fff; color: var(--upac-navy, #001F38); }

    .upac-quiz-badge { display: inline-flex; align-items: center; padding: 6px 12px; border-radius: 30px; font-size: 12.5px; font-weight: 800; letter-spacing: .4px; }
    .upac-quiz-badge.is-high { background: #fdc72f; color: #3d2c00; }
    .upac-quiz-badge.is-mid { background: #dbeafe; color: #0b4a86; }
    .upac-quiz-badge.is-low { background: #eef1f5; color: #5d6778; }
    .upac-quiz-badge.is-small { padding: 4px 10px; font-size: 11.5px; }

    .upac-quiz-h3 { margin: 30px 0 12px; font-size: 19px; color: var(--upac-navy, #001F38); }
    .upac-quiz-others { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .upac-quiz-other { display: grid; gap: 6px; align-content: start; padding: 18px 20px; border: 2px solid #e3e8f0; border-radius: 18px; color: inherit; text-decoration: none; transition: border-color .2s, transform .2s, box-shadow .2s; }
    .upac-quiz-other:hover { border-color: var(--upac-yellow, #f5b81c); transform: translateY(-2px); box-shadow: 0 14px 30px -18px rgba(0, 31, 56, .4); }
    .upac-quiz-other .upac-quiz-badge { justify-self: start; }
    .upac-quiz-other strong { font-size: 17.5px; color: var(--upac-navy, #001F38); }
    .upac-quiz-other small { color: #6b7587; font-size: 14px; }
    .upac-quiz-link { font-weight: 700; color: #0b4a86; font-size: 14px; }

    .upac-quiz-full { margin-top: 22px; border: 2px solid #eef1f5; border-radius: 16px; padding: 4px 18px; }
    .upac-quiz-full summary { cursor: pointer; padding: 12px 0; font-weight: 700; color: var(--upac-navy, #001F38); }
    .upac-quiz-full ul { list-style: none; margin: 0; padding: 4px 0 16px; display: grid; gap: 10px; }
    .upac-quiz-full li { display: grid; grid-template-columns: minmax(160px, 1.3fr) 2fr 110px; gap: 12px; align-items: center; font-size: 14.5px; }
    .upac-quiz-full-bar { height: 9px; border-radius: 9px; background: #edf1f7; overflow: hidden; }
    .upac-quiz-full-bar span { display: block; height: 100%; border-radius: 9px; transition: width .8s ease; }
    .upac-quiz-full-bar .is-high { background: #fdc72f; }
    .upac-quiz-full-bar .is-mid { background: #5b9bd5; }
    .upac-quiz-full-bar .is-low { background: #c5ccd8; }
    .upac-quiz-full-level { color: #6b7587; font-size: 13px; text-align: right; }

    .upac-quiz-note { display: flex; gap: 14px; align-items: flex-start; margin-top: 22px; padding: 16px 18px; border-radius: 16px; background: #fff6dd; }
    .upac-quiz-note i { font-size: 24px; color: #b9860a; }
    .upac-quiz-note p { margin: 0; color: #4a3d10; }

    .upac-quiz-mail { display: grid; gap: 12px; margin-top: 22px; padding: 18px 20px; border-radius: 16px; background: #f4f7fb; }
    .upac-quiz-mail strong { display: flex; align-items: center; gap: 8px; color: var(--upac-navy, #001F38); }
    .upac-quiz-mail small { display: block; color: #6b7587; font-size: 13.5px; margin-top: 2px; }
    .upac-quiz-mail-row { display: flex; gap: 10px; }
    .upac-quiz-mail-row input { flex: 1; min-width: 0; padding: 12px 16px; border: 2px solid #dfe5ee; border-radius: 50px; background: #fff; font-size: 15px; }
    .upac-quiz-mail-row input:focus { outline: none; border-color: var(--upac-navy, #001F38); }
    .upac-quiz-mail-msg { margin: 0; font-weight: 600; font-size: 14.5px; }
    .upac-quiz-mail-msg.is-sent { color: #0f7a4a; }
    .upac-quiz-mail-msg.is-error { color: #c0262d; }

    .upac-quiz-intro { color: #5d6778; margin: 22px 0 0; font-size: 14.5px; }
    .upac-quiz-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
    .upac-quiz-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 24px; border: 2px solid transparent; border-radius: 50px; background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); font-weight: 700; text-decoration: none; cursor: pointer; transition: transform .2s, filter .2s; }
    .upac-quiz-btn:hover { filter: brightness(.97); transform: translateY(-1px); }
    .upac-quiz-btn:disabled { opacity: .5; cursor: not-allowed; transform: none; }
    .upac-quiz-btn.is-ghost { background: #fff; border-color: #e3e8f0; }

    @media (max-width: 767px) {
        .upac-quiz-card { margin-top: -40px; padding: 26px 18px; border-radius: 20px; }
        .upac-quiz-q { font-size: 22px; }
        .upac-quiz-options, .upac-quiz-others { grid-template-columns: 1fr; }
        .upac-quiz-keys { display: none; }
        .upac-quiz-hero { grid-template-columns: 1fr; }
        .upac-quiz-hero-media { min-height: 150px; }
        .upac-quiz-hero-media::after { background: linear-gradient(180deg, transparent 40%, rgba(0, 31, 56, .65)); }
        .upac-quiz-hero-body { padding: 22px 20px; }
        .upac-quiz-profile { font-size: 24px; }
        .upac-quiz-full li { grid-template-columns: 1fr 90px; }
        .upac-quiz-full-bar { grid-column: 1 / -1; grid-row: 2; }
        .upac-quiz-mail-row { flex-direction: column; }
        .upac-quiz-confetti { inset: -26px -18px auto; width: calc(100% + 36px); }
    }
    @media (prefers-reduced-motion: reduce) {
        .upac-quiz-in, .upac-quiz-hero, .upac-quiz-orbit i, .upac-quiz-orbit span { animation: none !important; }
    }
</style>
</div>
