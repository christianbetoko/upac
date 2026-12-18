<div>
@section('meta_tags')
    <meta name="description" content="Offres de stages et d'emplois pour les étudiants et diplômés de l'Université Panafricaine du Congo, et recrutements de l'université.">
@endsection

<x-upac-hero
    :kicker="__('Carrières')"
    :title="__('Stages, emplois et <em>recrutements</em>')"
    :subtitle="__('Les opportunités proposées par nos partenaires aux étudiants et diplômés de l\'UPAC, et les postes ouverts au sein de l\'université.')"
    :image="asset('storage/pages/seed/15ans-stage-dgrad.jpg')"
    :crumbs="['Carrières']" />

<section class="upac-jobs">
    <div class="container">
        <div class="upac-jobs-filters" role="tablist" aria-label="{{ __('Type d\'offre') }}">
            <button type="button" wire:click="$set('type', '')" class="{{ $type === '' ? 'is-active' : '' }}">{{ __('Toutes les offres') }}</button>
            @foreach($types as $value => $label)
                <button type="button" wire:click="$set('type', @js($value))" class="{{ $type === $value ? 'is-active' : '' }}">{{ $label }}</button>
            @endforeach
        </div>

        <div class="upac-jobs-list" wire:loading.class="is-loading">
            @forelse($offers as $offer)
                <a href="{{ route('careers.show', $offer->slug) }}" class="upac-job {{ $offer->isClosed() ? 'is-closed' : '' }}" wire:key="job-{{ $offer->id }}">
                    <span class="upac-job-icon"><i class="{{ $offer->typeIcon() }}" aria-hidden="true"></i></span>
                    <div class="upac-job-body">
                        <div class="upac-job-tags">
                            <span class="upac-job-type">{{ $offer->typeLabel() }}</span>
                            @if($offer->isClosed())<span class="upac-job-closed">{{ __('Clôturée') }}</span>@endif
                        </div>
                        <h3>{{ $offer->tr('title') }}</h3>
                        <p class="upac-job-meta">
                            @if($offer->organization)<span><i class="ri-building-line"></i> {{ $offer->organization }}</span>@endif
                            @if($offer->location)<span><i class="ri-map-pin-line"></i> {{ $offer->location }}</span>@endif
                            @if($offer->contract)<span><i class="ri-time-line"></i> {{ $offer->contract }}</span>@endif
                            @if($offer->department)<span><i class="ri-graduation-cap-line"></i> {{ $offer->department->name }}</span>@endif
                        </p>
                        @if($offer->tr('summary'))<p class="upac-job-summary">{{ $offer->tr('summary') }}</p>@endif
                    </div>
                    <div class="upac-job-side">
                        @if($offer->deadline)
                            <span class="upac-job-deadline">{{ $offer->isClosed() ? 'Clôturée le' : 'Jusqu\'au' }} <strong>{{ $offer->deadline->translatedFormat('j M Y') }}</strong></span>
                        @endif
                        <span class="upac-job-more">{{ __('Voir l\'offre') }} <i class="ri-arrow-right-line"></i></span>
                    </div>
                </a>
            @empty
                <div class="upac-jobs-empty">
                    <i class="ri-briefcase-4-line" aria-hidden="true"></i>
                    <h3>{{ __('Aucune offre pour le moment') }}</h3>
                    <p>{{ __('Les nouvelles offres de stages et d\'emplois sont publiées ici et annoncées dans la lettre d\'information. Entreprise ou institution, vous souhaitez proposer un stage à nos étudiants ?') }} <a href="{{ route('contact') }}">{{ __('Contactez-nous') }}</a>.</p>
                </div>
            @endforelse
        </div>

        <div class="upac-jobs-partner">
            <div>
                <h3>{{ __('Vous recrutez ?') }}</h3>
                <p>{{ __('Entreprises, administrations, ONG : proposez vos stages et vos emplois aux étudiants et diplômés de l\'UPAC.') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="upac-jobs-btn">{{ __('Proposer une offre') }} <i class="ri-arrow-right-line"></i></a>
        </div>
    </div>
</section>

<style>
    .upac-jobs { padding: 50px 0 100px; background: var(--upac-cream, #faf7f0); }
    .upac-jobs-filters { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 28px; }
    .upac-jobs-filters button { padding: 10px 20px; border: 2px solid #e1e6ee; border-radius: 50px; background: #fff; color: var(--upac-navy, #001F38); font-weight: 600; cursor: pointer; }
    .upac-jobs-filters button.is-active { background: var(--upac-navy, #001F38); border-color: var(--upac-navy, #001F38); color: #fff; }
    .upac-jobs-list { display: grid; gap: 16px; transition: opacity .2s; }
    .upac-jobs-list.is-loading { opacity: .5; }
    .upac-job { display: flex; gap: 20px; align-items: flex-start; padding: 24px; border-radius: 20px; background: #fff; color: inherit; text-decoration: none; box-shadow: 0 10px 30px -22px rgba(0, 31, 56, .45); transition: transform .2s, box-shadow .2s; }
    .upac-job:hover { transform: translateY(-2px); box-shadow: 0 18px 36px -20px rgba(0, 31, 56, .5); }
    .upac-job.is-closed { opacity: .65; }
    .upac-job-icon { flex: none; display: inline-grid; place-items: center; width: 54px; height: 54px; border-radius: 16px; background: #fff6dd; color: #b9860a; font-size: 26px; }
    .upac-job-body { flex: 1; min-width: 0; }
    .upac-job-tags { display: flex; gap: 8px; margin-bottom: 6px; }
    .upac-job-type, .upac-job-closed { padding: 3px 10px; border-radius: 50px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; }
    .upac-job-type { background: #eaf1fa; color: #0b4a86; }
    .upac-job-closed { background: #fdeaea; color: #b42318; }
    .upac-job h3 { margin: 0 0 8px; font-size: 20px; color: var(--upac-navy, #001F38); }
    .upac-job-meta { display: flex; flex-wrap: wrap; gap: 6px 16px; margin: 0 0 8px; color: #6b7587; font-size: 14px; }
    .upac-job-summary { margin: 0; color: #4d5767; }
    .upac-job-side { flex: none; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; text-align: right; }
    .upac-job-deadline { font-size: 13px; color: #6b7587; }
    .upac-job-more { font-weight: 700; color: #0b4a86; font-size: 14px; white-space: nowrap; }
    .upac-jobs-empty { padding: 60px 30px; border-radius: 20px; background: #fff; text-align: center; }
    .upac-jobs-empty i { font-size: 46px; color: #b9860a; }
    .upac-jobs-empty h3 { margin: 10px 0; color: var(--upac-navy, #001F38); }
    .upac-jobs-empty p { max-width: 560px; margin: 0 auto; color: #5d6778; }
    .upac-jobs-partner { display: flex; flex-wrap: wrap; gap: 20px; align-items: center; justify-content: space-between; margin-top: 40px; padding: 32px 36px; border-radius: 22px; background: linear-gradient(135deg, var(--upac-navy, #001F38), #0b4a86); color: #fff; }
    .upac-jobs-partner h3 { margin: 0 0 6px; color: #fff; }
    .upac-jobs-partner p { margin: 0; color: rgba(255, 255, 255, .85); }
    .upac-jobs-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 24px; border-radius: 50px; background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); font-weight: 700; text-decoration: none; }
    @media (max-width: 767px) {
        .upac-job { flex-direction: column; }
        .upac-job-side { align-items: flex-start; text-align: left; }
    }
</style>
</div>
