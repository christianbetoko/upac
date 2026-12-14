@php($latest = $newsletter->latestContent())
@component('emails.newsletter.layout', ['title' => $newsletter->subject, 'preheader' => $newsletter->preheader, 'unsubscribeUrl' => $unsubscribeUrl])
    <h1 style="margin:0 0 18px; font-family: Georgia, serif; font-size:26px; line-height:1.25; color:#001f38;">{{ $newsletter->subject }}</h1>
    <div style="font-size:16px; line-height:1.7; color:#1f2a37;">{!! $newsletter->content !!}</div>

    @if($latest['posts']->isNotEmpty())
        <h2 style="margin:34px 0 14px; padding-top:22px; border-top:1px solid #eceae3; font-family: Georgia, serif; font-size:20px; color:#003A65;">Dernières actualités</h2>
        @foreach($latest['posts'] as $post)
            <p style="margin:0 0 14px;">
                <a href="{{ $post->subCategory ? route('single-post', ['subCategory' => $post->subCategory->slug, 'slug' => $post->slug]) : route('blog') }}" style="font-weight:bold; color:#001f38; text-decoration:none;">{{ $post->title }}</a><br>
                <span style="font-size:13px; color:#5f6b7a;">{{ optional($post->published_at ? \Carbon\Carbon::parse($post->published_at) : null)->translatedFormat('d F Y') }}</span>
            </p>
        @endforeach
    @endif

    @if($latest['events']->isNotEmpty())
        <h2 style="margin:30px 0 14px; font-family: Georgia, serif; font-size:20px; color:#003A65;">Prochains événements</h2>
        @foreach($latest['events'] as $event)
            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 0 14px;"><tr>
                <td style="width:56px; padding:8px 0; border-radius:10px; background:#003A65; text-align:center; color:#ffffff; vertical-align:top;">
                    <div style="font-size:20px; font-weight:bold;">{{ $event->event_date?->format('d') }}</div>
                    <div style="font-size:11px; text-transform:uppercase; color:#FDC72F;">{{ $event->event_date?->translatedFormat('M') }}</div>
                </td>
                <td style="padding-left:14px; vertical-align:top;">
                    <a href="{{ route('event-details', $event->slug) }}" style="font-weight:bold; color:#001f38; text-decoration:none;">{{ $event->title }}</a><br>
                    <span style="font-size:13px; color:#5f6b7a;">{{ $event->placeLabel() }}@if($event->timeRange()) · {{ $event->timeRange() }}@endif</span>
                </td>
            </tr></table>
        @endforeach
    @endif

    @if($latest['communiques']->isNotEmpty())
        <h2 style="margin:30px 0 14px; font-family: Georgia, serif; font-size:20px; color:#003A65;">Communiqués récents</h2>
        @foreach($latest['communiques'] as $communique)
            <p style="margin:0 0 12px;">
                <a href="{{ route('communique-details', $communique->slug) }}" style="font-weight:bold; color:#001f38; text-decoration:none;">{{ $communique->title }}</a><br>
                <span style="font-size:13px; color:#5f6b7a;">{{ $communique->published_at?->translatedFormat('d F Y') }} · {{ $communique->categoryLabel() }}</span>
            </p>
        @endforeach
    @endif

    <p style="margin:30px 0 10px; text-align:center;">
        <a href="{{ route('home') }}" style="display:inline-block; padding:14px 28px; border-radius:40px; background:#003A65; color:#ffffff; font-weight:bold; text-decoration:none;">Visiter le site de l'UPAC</a>
    </p>
@endcomponent
