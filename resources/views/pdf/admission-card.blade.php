{{-- Carte d'admission (format A6) jointe à l'email de confirmation. --}}
@php
    use App\Support\Brand;
    $logo = Brand::logoDataUri(140);
    $photo = $admission->photo && is_file(public_path('storage/' . $admission->photo)) ? public_path('storage/' . $admission->photo) : null;
    $initials = mb_strtoupper(mb_substr($admission->first_name, 0, 1) . mb_substr($admission->last_name, 0, 1));
    $year = now()->month >= 8 ? now()->year . '-' . (now()->year + 1) : (now()->year - 1) . '-' . now()->year;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Carte d'admission {{ $admission->code }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Helvetica, Arial, sans-serif; color: #1D2733; }
        .top { background: #001F38; color: #fff; padding: 20px 22px 46px; position: relative; }
        .top table { width: 100%; border-collapse: collapse; }
        .logo { width: 50px; height: 50px; background: #fff; border-radius: 10px; text-align: center; }
        .logo img { width: 40px; margin-top: 4px; }
        .brand { padding-left: 12px; }
        .brand-name { font-family: 'Times New Roman', serif; font-size: 22px; font-weight: bold; letter-spacing: 1px; }
        .brand-name span { color: #FDC72F; }
        .brand-sub { font-size: 8.5px; color: #B9CADB; letter-spacing: .4px; margin-top: 2px; }
        .ribbon { margin-top: 16px; }
        .ribbon span { display: inline-block; background: #FDC72F; color: #001F38; font-size: 9px; font-weight: bold; letter-spacing: 1.6px; padding: 5px 11px; border-radius: 20px; }
        .year { float: right; font-size: 9px; color: #B9CADB; margin-top: 5px; letter-spacing: .5px; }
        .stripe { height: 5px; background: #FDC72F; }

        .photo-wrap { text-align: center; margin-top: -40px; }
        .photo { width: 92px; height: 92px; border-radius: 14px; background: #E9EEF5; }
        .initials { display: inline-block; width: 92px; height: 92px; line-height: 92px; border-radius: 14px; background: #003A65; color: #FDC72F; font-family: 'Times New Roman', serif; font-size: 34px; font-weight: bold; }

        .name { text-align: center; font-family: 'Times New Roman', serif; font-size: 19px; font-weight: bold; color: #001F38; margin: 10px 18px 2px; line-height: 1.2; }
        .role { text-align: center; font-size: 8.5px; font-weight: bold; letter-spacing: 1.6px; color: #8A6406; text-transform: uppercase; }

        .info { width: 100%; margin: 14px 0 0; border-collapse: collapse; }
        .info td { padding: 5px 22px; font-size: 9.5px; border-bottom: 1px solid #EEF1F5; }
        .info td.k { color: #7A8699; width: 34%; }
        .info td.v { font-weight: bold; color: #1D2733; }

        .bottom { width: 100%; margin-top: 14px; border-collapse: collapse; }
        .bottom td { vertical-align: middle; }
        .code-label { font-size: 8px; font-weight: bold; letter-spacing: 1.4px; color: #7A8699; text-transform: uppercase; }
        .code { font-family: 'Courier New', monospace; font-size: 17px; font-weight: bold; letter-spacing: 1.5px; color: #001F38; margin-top: 3px; }
        .hint { font-size: 7.5px; color: #8995A6; margin-top: 6px; line-height: 1.4; }
        .qr { border: 1px solid #E3E8EF; border-radius: 8px; padding: 4px; background: #fff; }

        .foot { position: absolute; left: 0; right: 0; bottom: 0; background: #F2F5F9; border-top: 3px solid #003A65; padding: 8px 22px; font-size: 7px; color: #6B7785; line-height: 1.5; }
        .foot strong { color: #003A65; }
    </style>
</head>
<body>
    <div class="top">
        <table>
            <tr>
                <td width="50"><div class="logo">@if($logo)<img src="{{ $logo }}" alt="">@endif</div></td>
                <td class="brand">
                    <div class="brand-name">U<span>.</span>PA<span>.</span>C</div>
                    <div class="brand-sub">{{ Brand::name() }}</div>
                </td>
            </tr>
        </table>
        <div class="ribbon"><span>CARTE D'ADMISSION</span><span class="year" style="background:none; color:#B9CADB; padding:0; letter-spacing:.5px; font-weight:normal;">Année {{ $year }}</span></div>
    </div>
    <div class="stripe"></div>

    <div class="photo-wrap">
        @if($photo)
            <img class="photo" src="{{ $photo }}" alt="">
        @else
            <span class="initials">{{ $initials }}</span>
        @endif
    </div>

    <div class="name">{{ $admission->first_name }} {{ $admission->last_name }}</div>
    <div class="role">Candidat(e) à l'admission</div>

    <table class="info">
        <tr><td class="k">Filière</td><td class="v">{{ $admission->department->name ?? '—' }}</td></tr>
        <tr><td class="k">Niveau</td><td class="v">{{ $admission->level->name ?? '—' }}</td></tr>
        @if($admission->phone)<tr><td class="k">Téléphone</td><td class="v">{{ $admission->phone }}</td></tr>@endif
        <tr><td class="k">Frais</td><td class="v" style="color: {{ $admission->isPaid() ? '#0E7A43' : '#B25E00' }};">{{ $admission->isPaid() ? 'Réglés' : 'En attente de paiement' }}</td></tr>
    </table>

    <table class="bottom">
        <tr>
            <td style="padding-left: 22px;">
                <div class="code-label">Code du dossier</div>
                <div class="code">{{ $admission->code }}</div>
                <div class="hint">Présentez cette carte et ce code<br>lors de vos démarches à l'université.</div>
            </td>
            <td width="100" style="padding-right: 22px; text-align: right;">
                <img class="qr" src="data:image/png;base64,{{ $qrcode }}" width="78" height="78" alt="">
            </td>
        </tr>
    </table>

    <div class="foot">
        <strong>{{ Brand::websiteLabel() }}</strong>@if(Brand::email()) · {{ Brand::email() }}@endif<br>
        Document généré le {{ now()->format('d/m/Y à H:i') }} · Ne constitue pas une décision d'admission.
    </div>
</body>
</html>
