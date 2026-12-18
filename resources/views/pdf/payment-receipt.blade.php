{{-- Reçu de paiement (A5), joint aux emails et téléchargeable depuis le site et le backoffice. --}}
@php use App\Support\Brand; @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Reçu {{ $payment->reference }}</title>
    <style>
        @page { margin: 0; }
        body { margin: 0; font-family: Helvetica, Arial, sans-serif; font-size: 10.5px; color: #1D2733; }
        .top { background: #001F38; color: #fff; padding: 22px 34px; }
        .top table { width: 100%; border-collapse: collapse; }
        .top td { vertical-align: middle; }
        .logo { width: 54px; height: 54px; background: #fff; border-radius: 12px; text-align: center; }
        .logo img { width: 42px; margin-top: 5px; }
        .brand-name { font-family: 'Times New Roman', serif; font-size: 22px; font-weight: bold; letter-spacing: 1px; }
        .brand-name span { color: #FDC72F; }
        .brand-sub { font-size: 9px; color: #B9CADB; margin-top: 2px; }
        .doc { text-align: right; }
        .doc-title { font-size: 9px; font-weight: bold; letter-spacing: 2px; color: #FDC72F; }
        .doc-ref { font-family: 'Courier New', monospace; font-size: 12px; font-weight: bold; margin-top: 4px; }
        .stripe { height: 5px; background: #FDC72F; }

        .wrap { padding: 26px 34px 0; }
        h1 { margin: 0; font-family: 'Times New Roman', serif; font-size: 22px; color: #001F38; }
        .lead { color: #6B7785; margin-top: 4px; font-size: 10px; }
        .stamp { float: right; margin-top: -4px; border: 2px solid #12B76A; color: #0E7A43; border-radius: 8px; padding: 5px 12px; font-size: 13px; font-weight: bold; letter-spacing: 3px; transform: rotate(-8deg); }

        table.data { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.data td { padding: 9px 12px; border-bottom: 1px solid #E7EBF1; }
        table.data tr:first-child td { border-top: 1px solid #E7EBF1; }
        table.data td.k { width: 40%; color: #6B7785; background: #F6F8FB; font-size: 9.5px; }
        table.data td.v { font-weight: bold; }

        .total { margin-top: 18px; width: 100%; border-collapse: collapse; }
        .total td { padding: 14px 16px; background: #001F38; color: #fff; }
        .total .lbl { font-size: 10px; letter-spacing: 1.5px; font-weight: bold; color: #B9CADB; }
        .total .amt { text-align: right; font-family: 'Times New Roman', serif; font-size: 22px; font-weight: bold; color: #FDC72F; }

        .note { margin-top: 20px; padding: 11px 14px; background: #FFFCF2; border-left: 3px solid #FDC72F; font-size: 9px; color: #5C4A12; line-height: 1.55; }

        .foot { position: absolute; left: 0; right: 0; bottom: 0; padding: 12px 34px; background: #F2F5F9; border-top: 3px solid #003A65; font-size: 8px; color: #6B7785; line-height: 1.6; }
        .foot strong { color: #003A65; }
        .slogan { font-family: 'Times New Roman', serif; font-style: italic; color: #003A65; font-size: 9.5px; }
    </style>
</head>
<body>
    <div class="top">
        <table>
            <tr>
                <td width="54"><div class="logo">@if($logo)<img src="{{ $logo }}" alt="">@endif</div></td>
                <td style="padding-left: 12px;">
                    <div class="brand-name">U<span>.</span>PA<span>.</span>C</div>
                    <div class="brand-sub">{{ Brand::name() }}</div>
                </td>
                <td class="doc">
                    <div class="doc-title">REÇU DE PAIEMENT</div>
                    <div class="doc-ref">N° {{ $payment->reference }}</div>
                </td>
            </tr>
        </table>
    </div>
    <div class="stripe"></div>

    <div class="wrap">
        <div class="stamp">PAYÉ</div>
        <h1>Reçu de paiement</h1>
        <div class="lead">Émis le {{ now()->format('d/m/Y à H:i') }}</div>

        <table class="data">
            <tr><td class="k">Objet</td><td class="v">{{ $payable?->paymentLabel() ?? $payment->description }}</td></tr>
            <tr><td class="k">Payé par</td><td class="v">{{ $payable?->payerName() ?? '—' }}</td></tr>
            <tr><td class="k">Date du paiement</td><td class="v">{{ $payment->paid_at?->format('d/m/Y à H:i') }}</td></tr>
            <tr><td class="k">Moyen de paiement</td><td class="v">{{ $payment->methodLabel() }}@if($payment->phone) ({{ $payment->maskedPhone() }})@endif</td></tr>
            @if($payment->order_number)
                <tr><td class="k">N° de transaction FlexPay</td><td class="v">{{ $payment->order_number }}</td></tr>
            @endif
            @if($payment->provider === 'manual' && $payment->recorder)
                <tr><td class="k">Encaissé par</td><td class="v">{{ $payment->recorder->name }}</td></tr>
            @endif
        </table>

        <table class="total">
            <tr>
                <td class="lbl">MONTANT RÉGLÉ</td>
                <td class="amt">{{ $payment->amountLabel() }}</td>
            </tr>
        </table>

        <div class="note">
            Ce reçu est généré électroniquement et fait foi de paiement. Il peut être vérifié auprès du service Finance de l'U.PA.C
            en communiquant le numéro <strong>{{ $payment->reference }}</strong>.
        </div>
    </div>

    <div class="foot">
        <div class="slogan">{{ Brand::slogan() }}</div>
        @if(Brand::address()){{ Brand::address() }}<br>@endif
        @if(Brand::phone()){{ Brand::phone() }} · @endif @if(Brand::email()){{ Brand::email() }} · @endif<strong>{{ Brand::websiteLabel() }}</strong>
    </div>
</body>
</html>
