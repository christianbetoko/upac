<div>
@section('meta_tags')
    <meta name="description" content="Quiz d'orientation de l'Université Panafricaine du Congo : répondez à 8 questions et découvrez les filières qui vous correspondent.">
    <meta property="og:title" content="Quelle filière est faite pour moi ? – Quiz d'orientation UPAC">
    <meta property="og:description" content="8 questions, 2 minutes : découvrez les filières de l'UPAC qui vous correspondent.">
@endsection

<x-upac-hero
    :kicker="__('Orientation')"
    :title="__('Quelle filière est <em>faite pour moi</em> ?')"
    :subtitle="__('Répondez à 8 questions rapides et découvrez les filières de l\'UPAC qui correspondent le mieux à vos goûts et à votre projet.')"
    :image="asset('storage/pages/seed/amphitheatre.jpg')"
    :crumbs="['Quiz d\'orientation']" />

<section class="upac-quiz" wire:ignore
    x-data="{
        questions: @js(collect($questions)->map(fn ($q) => ['q' => $q['q'], 'key' => $q['key'] ?? null, 'options' => collect($q['options'])->map(fn ($o) => ['label' => $o[0], 'points' => (object) $o[1]])])),
        max: @js($max),
        departments: @js($departments),
        step: 0,
        answers: [],
        get done() { return this.step >= this.questions.length },
        get progress() { return Math.round(100 * Math.min(this.step, this.questions.length) / this.questions.length) },
        choose(i) {
            this.answers[this.step] = i;
            setTimeout(() => { this.step++; this.$nextTick(() => this.$refs.top?.scrollIntoView({ behavior: 'smooth', block: 'start' })) }, 180);
        },
        back() { if (this.step > 0) this.step-- },
        restart() { this.step = 0; this.answers = [] },
        get works() {
            const i = this.questions.findIndex(q => q.key === 'work');
            return i >= 0 && this.answers[i] === 0;
        },
        get results() {
            const score = {};
            this.answers.forEach((a, qi) => {
                const pts = this.questions[qi]?.options[a]?.points || {};
                Object.entries(pts).forEach(([slug, p]) => score[slug] = (score[slug] || 0) + p);
            });
            return Object.entries(score)
                .filter(([slug]) => this.departments[slug])
                .map(([slug, s]) => ({ slug, match: Math.round(100 * s / (this.max[slug] || 1)), ...this.departments[slug] }))
                .sort((a, b) => b.match - a.match)
                .slice(0, 3);
        },
        share() {
            const text = 'J\'ai fait le quiz d\'orientation de l\'UPAC : ' + (this.results[0]?.name || '') + ' est faite pour moi ! Et toi ?';
            if (navigator.share) navigator.share({ title: 'Quiz d\'orientation UPAC', text, url: location.href });
            else window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(location.href), '_blank', 'noopener');
        },
    }">
    <div class="container" x-ref="top">
        <div class="upac-quiz-card">
            {{-- Questions --}}
            <template x-if="!done">
                <div>
                    <div class="upac-quiz-progress" role="progressbar" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                        <span :style="'width:' + progress + '%'"></span>
                    </div>
                    <div class="upac-quiz-meta">
                        <span>{{ __('Question') }} <strong x-text="step + 1"></strong> {{ __('sur') }} <span x-text="questions.length"></span></span>
                        <button type="button" class="upac-quiz-back" x-show="step > 0" @click="back()"><i class="ri-arrow-left-line"></i> {{ __('Précédente') }}</button>
                    </div>
                    <h2 class="upac-quiz-q" x-text="questions[step].q"></h2>
                    <div class="upac-quiz-options">
                        <template x-for="(option, i) in questions[step].options" :key="step + '-' + i">
                            <button type="button" class="upac-quiz-option" :class="answers[step] === i && 'is-selected'" @click="choose(i)">
                                <span class="upac-quiz-letter" x-text="String.fromCharCode(65 + i)"></span>
                                <span x-text="option.label"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Résultats --}}
            <template x-if="done">
                <div class="upac-quiz-results">
                    <span class="upac-quiz-kicker">{{ __('Votre résultat') }}</span>
                    <h2>{{ __('Les filières qui vous correspondent') }}</h2>
                    <p class="upac-quiz-intro">{{ __('Ce quiz donne une première piste : prenez le temps de découvrir chaque filière, et n\'hésitez pas à en parler avec nos équipes.') }}</p>
                    <div class="upac-quiz-list">
                        <template x-for="(r, i) in results" :key="r.slug">
                            <a :href="r.url" class="upac-quiz-result" :class="i === 0 && 'is-top'">
                                <div class="upac-quiz-rank" x-text="i === 0 ? 'Votre meilleur choix' : 'Choix n°' + (i + 1)"></div>
                                <div class="upac-quiz-result-head">
                                    <strong x-text="r.name"></strong>
                                    <span class="upac-quiz-match" x-text="r.match + ' %'"></span>
                                </div>
                                <div class="upac-quiz-bar"><span :style="'width:' + r.match + '%'"></span></div>
                                <p x-text="r.tagline || 'Découvrez le programme, les parcours et les débouchés.'"></p>
                                <span class="upac-quiz-link">{{ __('Découvrir la filière') }} <i class="ri-arrow-right-line"></i></span>
                            </a>
                        </template>
                    </div>
                    <div class="upac-quiz-note" x-show="works">
                        <i class="ri-moon-clear-line" aria-hidden="true"></i>
                        <p><strong>{{ __('Vous travaillez ?') }}</strong> {{ __('L\'UPAC organise aussi des') }} <strong>{{ __('cours du soir') }}</strong> {{ __(': vous pouvez étudier à votre rythme, avec le même niveau d\'exigence.') }}</p>
                    </div>
                    <div class="upac-quiz-actions">
                        <a href="{{ route('admission') }}" class="upac-quiz-btn">{{ __('Déposer ma candidature') }} <i class="ri-arrow-right-line"></i></a>
                        <button type="button" class="upac-quiz-btn is-ghost" @click="share()"><i class="ri-share-forward-line"></i> {{ __('Partager') }}</button>
                        <button type="button" class="upac-quiz-btn is-ghost" @click="restart()"><i class="ri-restart-line"></i> {{ __('Recommencer') }}</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

<style>
    .upac-quiz { padding: 10px 0 100px; background: var(--upac-cream, #faf7f0); }
    .upac-quiz-card { max-width: 820px; margin: -60px auto 0; position: relative; z-index: 2; padding: 44px 48px; border-radius: 26px; background: #fff; box-shadow: 0 30px 60px -30px rgba(0, 31, 56, .35); }
    .upac-quiz-progress { height: 8px; border-radius: 8px; background: #edf1f7; overflow: hidden; }
    .upac-quiz-progress span { display: block; height: 100%; border-radius: 8px; background: linear-gradient(90deg, var(--upac-navy, #001F38), #0b4a86); transition: width .35s ease; }
    .upac-quiz-meta { display: flex; justify-content: space-between; align-items: center; margin: 14px 0 26px; color: #6b7587; font-size: 14px; }
    .upac-quiz-back { border: 0; background: none; color: var(--upac-navy, #001F38); font-weight: 600; font-size: 14px; cursor: pointer; }
    .upac-quiz-q { margin: 0 0 24px; font-size: 27px; line-height: 1.3; color: var(--upac-navy, #001F38); }
    .upac-quiz-options { display: grid; gap: 12px; }
    .upac-quiz-option { display: flex; align-items: center; gap: 14px; width: 100%; padding: 16px 18px; border: 2px solid #e3e8f0; border-radius: 16px; background: #fff; color: #1d2433; font-size: 16px; font-weight: 500; text-align: left; cursor: pointer; transition: border-color .2s, background .2s, transform .2s; }
    .upac-quiz-option:hover { border-color: var(--upac-yellow, #f5b81c); background: #fffaf0; transform: translateX(3px); }
    .upac-quiz-option.is-selected { border-color: var(--upac-navy, #001F38); background: #f1f5fb; }
    .upac-quiz-letter { flex: none; display: inline-grid; place-items: center; width: 34px; height: 34px; border-radius: 10px; background: #f1f4f9; color: var(--upac-navy, #001F38); font-weight: 700; }
    .upac-quiz-option:hover .upac-quiz-letter, .upac-quiz-option.is-selected .upac-quiz-letter { background: var(--upac-yellow, #f5b81c); }
    .upac-quiz-kicker { color: #b9860a; font-weight: 700; font-size: 13px; letter-spacing: 1.4px; text-transform: uppercase; }
    .upac-quiz-results h2 { margin: 6px 0 10px; font-size: 30px; color: var(--upac-navy, #001F38); }
    .upac-quiz-intro { color: #5d6778; margin-bottom: 26px; }
    .upac-quiz-list { display: grid; gap: 14px; }
    .upac-quiz-result { display: block; padding: 20px 22px; border: 2px solid #e3e8f0; border-radius: 18px; color: inherit; text-decoration: none; transition: border-color .2s, transform .2s, box-shadow .2s; }
    .upac-quiz-result:hover { border-color: var(--upac-yellow, #f5b81c); transform: translateY(-2px); box-shadow: 0 14px 30px -18px rgba(0, 31, 56, .4); }
    .upac-quiz-result.is-top { border-color: var(--upac-navy, #001F38); background: linear-gradient(135deg, #f6f9fd, #fff); }
    .upac-quiz-rank { font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #8a94a6; }
    .upac-quiz-result.is-top .upac-quiz-rank { color: #b9860a; }
    .upac-quiz-result-head { display: flex; justify-content: space-between; gap: 12px; align-items: baseline; margin: 4px 0 10px; }
    .upac-quiz-result-head strong { font-size: 19px; color: var(--upac-navy, #001F38); }
    .upac-quiz-match { font-weight: 800; font-size: 18px; color: var(--upac-navy, #001F38); }
    .upac-quiz-bar { height: 7px; border-radius: 7px; background: #edf1f7; overflow: hidden; margin-bottom: 12px; }
    .upac-quiz-bar span { display: block; height: 100%; background: var(--upac-yellow, #f5b81c); border-radius: 7px; }
    .upac-quiz-result p { margin: 0 0 8px; color: #5d6778; font-size: 15px; }
    .upac-quiz-link { font-weight: 700; color: #0b4a86; font-size: 14px; }
    .upac-quiz-note { display: flex; gap: 14px; align-items: flex-start; margin-top: 22px; padding: 16px 18px; border-radius: 16px; background: #fff6dd; }
    .upac-quiz-note i { font-size: 24px; color: #b9860a; }
    .upac-quiz-note p { margin: 0; color: #4a3d10; }
    .upac-quiz-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
    .upac-quiz-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 24px; border: 0; border-radius: 50px; background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); font-weight: 700; text-decoration: none; cursor: pointer; }
    .upac-quiz-btn.is-ghost { background: #fff; border: 2px solid #e3e8f0; }
    .upac-quiz-btn:hover { filter: brightness(.97); }
    @media (max-width: 767px) {
        .upac-quiz-card { margin-top: -40px; padding: 28px 20px; border-radius: 20px; }
        .upac-quiz-q { font-size: 22px; }
        .upac-quiz-results h2 { font-size: 24px; }
    }
</style>
</div>
