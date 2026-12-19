@extends('emails.layouts.upac')

@php
    $profiles = \App\Support\OrientationQuiz::profiles();
    $levels = collect(\App\Support\OrientationQuiz::LEVELS)->map(fn ($l) => __($l['label']));
    $levelColors = ['high' => ['#FDC72F', '#3D2C00'], 'mid' => ['#DBEAFE', '#0B4A86'], 'low' => ['#EEF1F5', '#5D6778']];
    $top = $results[0];
    $topDept = $departments[$top['slug']];
@endphp

@section('title', __('Votre résultat au quiz d\'orientation'))
@section('kicker', __('Orientation'))
@section('preheader', __('Votre profil') . ' : ' . __($profiles[$top['slug']][0] ?? '') . ' — ' . $topDept['name'])
@section('reason', __('Vous recevez cet e-mail car vous avez demandé votre résultat au quiz d\'orientation du site de l\'U.PA.C. Votre adresse n\'a pas été enregistrée.'))

@section('content')
    <p style="margin:0 0 14px;">{{ __('Bonjour,') }}</p>
    <p style="margin:0 0 18px;">{{ __('Merci d\'avoir fait le quiz d\'orientation de l\'Université Panafricaine du Congo. Voici votre résultat, à relire tranquillement ou à partager avec vos proches.') }}</p>

    {{-- Profil et meilleure filière --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 18px;">
        <tr>
            <td style="background:#001F38; border-radius:16px; padding:24px 26px; color:#FFFFFF;">
                <div style="font-size:11.5px; font-weight:bold; letter-spacing:1.3px; text-transform:uppercase; color:#FDC72F;">{{ __('Votre profil') }}</div>
                <div style="margin:6px 0 8px; font-family: Georgia, 'Times New Roman', serif; font-size:24px; font-weight:bold; line-height:1.2; color:#FFFFFF;">{{ __($profiles[$top['slug']][0] ?? '') }}</div>
                <div style="font-size:14.5px; line-height:1.6; color:#D6E0EC;">{{ __($profiles[$top['slug']][1] ?? '') }}</div>
                <div style="margin-top:16px; padding:12px 14px; border-radius:12px; background:#0B3558;">
                    <div style="font-size:12.5px; color:#B9C7D8;">{{ __('La filière faite pour vous') }}</div>
                    <div style="font-size:19px; font-weight:bold; color:#FFFFFF;">{{ $topDept['name'] }}</div>
                </div>
                @if($top['reasons'])
                    <div style="margin-top:14px; font-size:13px; color:#B9C7D8;">{{ __('Pourquoi ? Vous avez choisi :') }}</div>
                    @foreach($top['reasons'] as $reason)
                        <div style="font-size:14px; line-height:1.6; color:#FFFFFF;"><span style="color:#FDC72F;">&#10003;</span> {{ __($reason) }}</div>
                    @endforeach
                @endif
            </td>
        </tr>
    </table>

    <x-upac-mail.button :url="$topDept['apply']" color="yellow">{{ __('Candidater dans cette filière') }}</x-upac-mail.button>
    <p style="margin:0 0 22px; font-size:14px;"><a href="{{ $topDept['url'] }}" style="color:#0B5A94; font-weight:bold;">{{ __('Découvrir la filière') }} {{ $topDept['name'] }}</a></p>

    {{-- Autres pistes --}}
    @if(count($results) > 1)
        <p style="margin:0 0 8px; font-size:12px; font-weight:bold; letter-spacing:1.2px; text-transform:uppercase; color:#7A8699;">{{ __('À explorer aussi') }}</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
            @foreach(array_slice($results, 1) as $r)
                @php($d = $departments[$r['slug']] ?? null)
                @continue(! $d)
                @php([$bg, $fg] = $levelColors[$r['level']] ?? $levelColors['low'])
                <tr>
                    <td style="padding:12px 0; border-bottom:1px solid #E6EBF2;">
                        <span style="display:inline-block; padding:3px 10px; border-radius:20px; background:{{ $bg }}; color:{{ $fg }}; font-size:11.5px; font-weight:bold;">{{ $levels[$r['level']] }}</span><br>
                        <a href="{{ $d['url'] }}" style="font-size:16px; font-weight:bold; color:#001F38; text-decoration:none;">{{ $d['name'] }}</a><br>
                        <span style="font-size:13.5px; color:#5D6778;">{{ __($profiles[$r['slug']][0] ?? '') }}</span>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    @if($works)
        <x-upac-mail.callout type="warning"><strong>{{ __('Vous travaillez ?') }}</strong> {{ __('L\'UPAC organise aussi des') }} <strong>{{ __('cours du soir') }}</strong> {{ __(': vous pouvez étudier à votre rythme, avec le même niveau d\'exigence.') }}</x-upac-mail.callout>
    @endif

    <x-upac-mail.callout type="info">{{ __('Ce quiz donne une première piste : prenez le temps de découvrir chaque filière, et n\'hésitez pas à en parler avec nos équipes.') }} {{ __('Vous pouvez aussi poser vos questions à Will, l\'assistant virtuel du site.') }}</x-upac-mail.callout>

    <p style="margin:0;"><a href="{{ route('orientation') }}" style="color:#0B5A94; font-weight:bold;">{{ __('Refaire le quiz') }}</a></p>
@endsection
