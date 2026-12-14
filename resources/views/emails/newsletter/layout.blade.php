{{-- Gabarit HTML commun des emails de la newsletter (tableaux + styles en ligne pour les messageries). --}}
@php
    $enterprise = \App\Models\Enterprise::current();
    $logo = $enterprise?->logo_without_bg ?: $enterprise?->logo;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'U.PA.C' }}</title>
</head>
<body style="margin:0; padding:0; background:#F6F4EE; font-family: Arial, Helvetica, sans-serif; color:#1f2a37;">
    @if(! empty($preheader))
        <div style="display:none; max-height:0; overflow:hidden; opacity:0;">{{ $preheader }}</div>
    @endif
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F6F4EE;">
        <tr>
            <td align="center" style="padding:28px 12px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width:100%; max-width:600px; background:#ffffff; border-radius:18px; overflow:hidden;">
                    <tr>
                        <td style="height:5px; background:#003A65; font-size:0; line-height:0;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>
                                <td style="height:5px; width:34%; background:#003A65;"></td>
                                <td style="height:5px; width:33%; background:#FDC72F;"></td>
                                <td style="height:5px; width:33%; background:#d7141a;"></td>
                            </tr></table>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#001f38; padding:26px 32px;">
                            <table role="presentation" cellspacing="0" cellpadding="0"><tr>
                                @if($logo)
                                    <td style="padding-right:14px;"><img src="{{ asset('storage/' . $logo) }}" alt="" width="52" height="52" style="display:block; border:0;"></td>
                                @endif
                                <td>
                                    <div style="font-family: Georgia, serif; font-size:22px; font-weight:bold; color:#ffffff;">U.PA.C</div>
                                    <div style="font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#FDC72F;">{{ $enterprise?->name ?? 'Université Panafricaine du Congo' }}</div>
                                </td>
                            </tr></table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:34px 32px 10px; font-size:16px; line-height:1.65;">
                            {!! $slot !!}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px 30px; background:#F6F4EE; font-size:12.5px; line-height:1.6; color:#5f6b7a; text-align:center;">
                            {{ $enterprise?->name ?? 'Université Panafricaine du Congo' }}@if($enterprise?->address) · {{ $enterprise->address }}@endif<br>
                            <a href="{{ route('home') }}" style="color:#003A65; font-weight:bold; text-decoration:none;">{{ preg_replace('#^https?://#', '', url('/')) }}</a>
                            @if(! empty($unsubscribeUrl))
                                <br><br>Vous recevez cet email car vous êtes inscrit(e) à la lettre d'information de l'UPAC.<br>
                                <a href="{{ $unsubscribeUrl }}" style="color:#5f6b7a;">Se désinscrire</a>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
