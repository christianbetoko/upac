{{-- Mise en page commune des emails de l'UPAC (styles en ligne : compatibles Gmail, Outlook, mobiles). --}}
@php
    use App\Support\Brand;
    // Logo intégré à l'email (s'affiche même si les images distantes sont bloquées) ; lien public en aperçu.
    $logoPng = Brand::logoPng(160);
    $logoSrc = isset($message) && $logoPng ? $message->embedData($logoPng, 'upac-logo.png', 'image/png') : asset('assets/images/logo.png');
    $navy = '#001F38'; $blue = '#003A65'; $yellow = '#FDC72F';
@endphp
<!DOCTYPE html>
<html lang="fr" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <title>@yield('title') - U.PA.C</title>
    <style>
        body { margin: 0; padding: 0; }
        a { color: {{ $blue }}; }
        @media only screen and (max-width: 620px) {
            .upac-card { width: 100% !important; border-radius: 0 !important; }
            .upac-pad { padding-left: 22px !important; padding-right: 22px !important; }
            .upac-title { font-size: 23px !important; }
            .upac-stack td { display: block !important; width: 100% !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background:#EEF1F6; font-family: Arial, Helvetica, sans-serif; color:#1D2733; -webkit-font-smoothing: antialiased;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">@yield('preheader')&#8199;&#65279;&#847;&#8199;&#65279;&#847;&#8199;&#65279;&#847;</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#EEF1F6;">
        <tr>
            <td align="center" style="padding:28px 12px;">
                <table role="presentation" class="upac-card" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; background:#FFFFFF; border-radius:18px; overflow:hidden; box-shadow:0 12px 30px rgba(0,31,56,.10);">

                    {{-- En-tête --}}
                    <tr>
                        <td bgcolor="{{ $navy }}" style="background:{{ $navy }}; background-image:linear-gradient(135deg, {{ $navy }} 0%, {{ $blue }} 100%); padding:26px 32px;" class="upac-pad">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="68" valign="middle" style="width:68px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
                                            <td width="60" height="60" align="center" valign="middle" bgcolor="#FFFFFF" style="width:60px; height:60px; background:#FFFFFF; border-radius:14px;">
                                                <img src="{{ $logoSrc }}" width="46" alt="U.PA.C" style="display:block; width:46px; height:auto; border:0;">
                                            </td>
                                        </tr></table>
                                    </td>
                                    <td valign="middle" style="padding-left:14px;">
                                        <div style="font-family: Georgia, 'Times New Roman', serif; font-size:24px; font-weight:bold; letter-spacing:1px; color:#FFFFFF; line-height:1.1;">U<span style="color:{{ $yellow }};">.</span>PA<span style="color:{{ $yellow }};">.</span>C</div>
                                        <div style="font-size:12px; color:#C9D6E3; letter-spacing:.5px; margin-top:3px;">{{ Brand::name() }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr><td height="5" bgcolor="{{ $yellow }}" style="height:5px; line-height:5px; font-size:0; background:{{ $yellow }};">&nbsp;</td></tr>

                    {{-- Titre --}}
                    <tr>
                        <td class="upac-pad" style="padding:32px 36px 4px;">
                            @hasSection('kicker')
                                <div style="display:inline-block; padding:5px 12px; border-radius:30px; background:#FFF6DA; color:#8A6406; font-size:11.5px; font-weight:bold; letter-spacing:1.2px; text-transform:uppercase;">@yield('kicker')</div>
                            @endif
                            <h1 class="upac-title" style="margin:14px 0 0; font-family: Georgia, 'Times New Roman', serif; font-size:26px; line-height:1.25; color:{{ $navy }}; font-weight:bold;">@yield('title')</h1>
                        </td>
                    </tr>

                    {{-- Contenu --}}
                    <tr>
                        <td class="upac-pad" style="padding:18px 36px 8px; font-size:15px; line-height:1.65; color:#33404F;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Signature --}}
                    <tr>
                        <td class="upac-pad" style="padding:10px 36px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #E7EBF1;">
                                <tr><td style="padding-top:18px; font-size:14.5px; line-height:1.6; color:#33404F;">
                                    Cordialement,<br>
                                    <strong style="color:{{ $navy }};">@hasSection('signature')@yield('signature')@else L'équipe de l'U.PA.C @endif</strong><br>
                                    <span style="color:#7A8699; font-size:13px;">{{ Brand::name() }}</span>
                                </td></tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Pied de page --}}
                    <tr>
                        <td bgcolor="{{ $navy }}" class="upac-pad" style="background:{{ $navy }}; padding:24px 36px; font-size:12.5px; line-height:1.7; color:#AFC0D1;">
                            <div style="font-family: Georgia, 'Times New Roman', serif; font-style:italic; color:{{ $yellow }}; font-size:13.5px; margin-bottom:8px;">{{ Brand::slogan() }}</div>
                            @if(Brand::address())<div>{{ Brand::address() }}</div>@endif
                            <div>
                                @if(Brand::phone()){{ Brand::phone() }} &nbsp;·&nbsp; @endif
                                @if(Brand::email())<a href="mailto:{{ Brand::email() }}" style="color:#FFFFFF; text-decoration:none;">{{ Brand::email() }}</a> &nbsp;·&nbsp; @endif
                                <a href="{{ Brand::website() }}" style="color:#FFFFFF; text-decoration:none; font-weight:bold;">{{ Brand::websiteLabel() }}</a>
                            </div>
                        </td>
                    </tr>
                </table>

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:100%;">
                    <tr><td align="center" style="padding:16px 20px 0; font-size:11.5px; line-height:1.6; color:#8995A6;">
                        @yield('reason')
                        <br>© {{ date('Y') }} {{ Brand::name() }}. Tous droits réservés.
                    </td></tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
