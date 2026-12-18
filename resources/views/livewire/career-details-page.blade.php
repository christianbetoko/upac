<div>
@section('meta_tags')
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($offer->tr('summary') ?: strip_tags((string) $offer->tr('description')), 155) }}">
    <meta property="og:title" content="{{ $offer->tr('title') }} – Carrières UPAC">
@endsection

<x-upac-hero
    :kicker="$offer->typeLabel()"
    :title="e($offer->tr('title'))"
    :subtitle="$offer->organization"
    :image="asset('storage/pages/seed/15ans-stage-dgrad.jpg')"
    :crumbs="['Carrières' => route('careers'), \Illuminate\Support\Str::limit($offer->tr('title'), 40)]" />

<section class="upac-jobd">
    <div class="container">
        <div class="upac-jobd-grid">
            <article class="upac-jobd-main">
                @if($offer->isClosed())
                    <div class="upac-jobd-alert"><i class="ri-information-line"></i> {{ __('Cette offre est clôturée depuis le :date.', ['date' => $offer->deadline->translatedFormat('j F Y')]) }}</div>
                @endif
                @if($offer->tr('description'))
                    <h2>{{ __('Missions et description') }}</h2>
                    <div class="upac-jobd-content">{!! \App\Support\SafeHtml::clean($offer->tr('description')) !!}</div>
                @endif
                @if($offer->tr('requirements'))
                    <h2>{{ __('Profil recherché') }}</h2>
                    <div class="upac-jobd-content">{!! \App\Support\SafeHtml::clean($offer->tr('requirements')) !!}</div>
                @endif
                @if($offer->tr('how_to_apply'))
                    <h2>{{ __('Comment postuler') }}</h2>
                    <p class="upac-jobd-content">{!! nl2br(e($offer->tr('how_to_apply'))) !!}</p>
                @endif
            </article>

            <aside class="upac-jobd-side">
                <div class="upac-jobd-card">
                    <ul>
                        <li><span>{{ __('Type') }}</span><strong>{{ $offer->typeLabel() }}</strong></li>
                        @if($offer->organization)<li><span>{{ __('Structure') }}</span><strong>{{ $offer->organization }}</strong></li>@endif
                        @if($offer->location)<li><span>{{ __('Lieu') }}</span><strong>{{ $offer->location }}</strong></li>@endif
                        @if($offer->contract)<li><span>{{ __('Contrat') }}</span><strong>{{ $offer->contract }}</strong></li>@endif
                        @if($offer->department)<li><span>{{ __('Filière') }}</span><strong><a href="{{ route('filiere', $offer->department->slug) }}">{{ $offer->department->name }}</a></strong></li>@endif
                        @if($offer->deadline)<li><span>{{ __('Date limite') }}</span><strong>{{ $offer->deadline->translatedFormat('j F Y') }}</strong></li>@endif
                        <li><span>{{ __('Publiée le') }}</span><strong>{{ ($offer->published_at ?? $offer->created_at)->translatedFormat('j F Y') }}</strong></li>
                    </ul>
                    @unless($offer->isClosed())
                        @if($offer->apply_url)
                            <a href="{{ $offer->apply_url }}" target="_blank" rel="noopener nofollow" class="upac-jobs-btn upac-jobd-btn">{{ __('Postuler') }} <i class="ri-external-link-line"></i></a>
                        @endif
                        @if($offer->apply_email)
                            <a href="mailto:{{ $offer->apply_email }}?subject={{ rawurlencode('Candidature : ' . $offer->tr('title')) }}" class="upac-jobs-btn upac-jobd-btn is-ghost">{{ __('Envoyer ma candidature') }} <i class="ri-mail-send-line"></i></a>
                        @endif
                    @endunless
                </div>
                <a href="{{ route('careers') }}" class="upac-jobd-back"><i class="ri-arrow-left-line"></i> {{ __('Toutes les offres') }}</a>
            </aside>
        </div>

        @if($others->isNotEmpty())
            <h2 class="upac-jobd-others-title">{{ __('Autres offres ouvertes') }}</h2>
            <div class="upac-jobd-others">
                @foreach($others as $other)
                    <a href="{{ route('careers.show', $other->slug) }}" class="upac-jobd-other">
                        <span class="upac-job-type">{{ $other->typeLabel() }}</span>
                        <strong>{{ $other->tr('title') }}</strong>
                        @if($other->organization)<span>{{ $other->organization }}</span>@endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<style>
    .upac-jobd { padding: 50px 0 100px; background: var(--upac-cream, #faf7f0); }
    .upac-jobd-grid { display: grid; grid-template-columns: 1fr 340px; gap: 30px; align-items: start; }
    .upac-jobd-main { padding: 34px 38px; border-radius: 22px; background: #fff; }
    .upac-jobd-main h2 { margin: 26px 0 12px; font-size: 22px; color: var(--upac-navy, #001F38); }
    .upac-jobd-main h2:first-child, .upac-jobd-alert + h2 { margin-top: 0; }
    .upac-jobd-content { color: #3d4757; line-height: 1.7; }
    .upac-jobd-alert { display: flex; gap: 8px; align-items: center; margin-bottom: 22px; padding: 12px 16px; border-radius: 12px; background: #fdeaea; color: #b42318; font-weight: 600; }
    .upac-jobd-card { padding: 26px; border-radius: 22px; background: #fff; position: sticky; top: 120px; }
    .upac-jobd-card ul { list-style: none; margin: 0 0 20px; padding: 0; }
    .upac-jobd-card li { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #eef1f5; font-size: 14.5px; }
    .upac-jobd-card li span { color: #6b7587; }
    .upac-jobd-card li strong { color: var(--upac-navy, #001F38); text-align: right; }
    .upac-jobs-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 24px; border-radius: 50px; background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); font-weight: 700; text-decoration: none; }
    .upac-jobd-btn { width: 100%; justify-content: center; margin-top: 10px; }
    .upac-jobd-btn.is-ghost { background: #fff; border: 2px solid #e1e6ee; }
    .upac-jobd-back { display: inline-flex; gap: 6px; margin-top: 16px; color: #0b4a86; font-weight: 600; }
    .upac-jobd-others-title { margin: 50px 0 18px; font-size: 24px; color: var(--upac-navy, #001F38); }
    .upac-jobd-others { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
    .upac-jobd-other { display: flex; flex-direction: column; gap: 6px; padding: 20px; border-radius: 18px; background: #fff; color: inherit; text-decoration: none; }
    .upac-jobd-other strong { color: var(--upac-navy, #001F38); }
    .upac-jobd-other span:last-child { color: #6b7587; font-size: 14px; }
    .upac-job-type { align-self: flex-start; padding: 3px 10px; border-radius: 50px; background: #eaf1fa; color: #0b4a86; font-size: 12px; font-weight: 700; text-transform: uppercase; }
    @media (max-width: 991px) { .upac-jobd-grid { grid-template-columns: 1fr; } .upac-jobd-main { padding: 26px 22px; } }
</style>
</div>
