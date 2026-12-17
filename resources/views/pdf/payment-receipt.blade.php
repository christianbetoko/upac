<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Reçu {{ $payment->reference }}</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif; font-size: 11px; color: #1d2733; }
        .head { border-bottom: 3px solid #003A65; padding-bottom: 10px; margin-bottom: 18px; }
        .head td { vertical-align: middle; }
        .univ { font-size: 13px; font-weight: bold; color: #003A65; }
        .muted { color: #6b7785; font-size: 9.5px; }
        h1 { font-size: 17px; color: #003A65; margin: 0 0 4px; letter-spacing: .5px; }
        .badge { display: inline-block; background: #e5f6ec; color: #11703a; border: 1px solid #9fd8b5; border-radius: 12px; padding: 3px 10px; font-weight: bold; font-size: 10px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.data td { padding: 7px 9px; border-bottom: 1px solid #e7e9ec; }
        table.data td.k { width: 38%; color: #6b7785; background: #f7f8fa; }
        .total { margin-top: 16px; padding: 12px 14px; background: #003A65; color: #fff; font-size: 14px; font-weight: bold; }
        .total span { float: right; }
        .foot { margin-top: 26px; font-size: 9px; color: #6b7785; border-top: 1px dashed #c9cfd6; padding-top: 8px; line-height: 1.5; }
    </style>
</head>
<body>
    <table class="head" width="100%">
        <tr>
            <td width="70">@if($logo)<img src="{{ $logo }}" height="54">@endif</td>
            <td>
                <div class="univ">Université Panafricaine du Congo — U.PA.C</div>
                <div class="muted">Kinshasa, République Démocratique du Congo · upac.ac.cd</div>
            </td>
        </tr>
    </table>

    <h1>REÇU DE PAIEMENT</h1>
    <span class="badge">PAYÉ</span>
    <span class="muted">&nbsp; N° {{ $payment->reference }}</span>

    <table class="data">
        <tr><td class="k">Objet</td><td>{{ $payable?->paymentLabel() ?? $payment->description }}</td></tr>
        <tr><td class="k">Payé par</td><td>{{ $payable?->payerName() ?? '—' }}</td></tr>
        <tr><td class="k">Date du paiement</td><td>{{ $payment->paid_at?->format('d/m/Y à H:i') }}</td></tr>
        <tr><td class="k">Moyen de paiement</td><td>{{ $payment->methodLabel() }}@if($payment->phone) ({{ $payment->maskedPhone() }})@endif</td></tr>
        @if($payment->order_number)
            <tr><td class="k">N° de transaction FlexPay</td><td>{{ $payment->order_number }}</td></tr>
        @endif
        @if($payment->provider === 'manual' && $payment->recorder)
            <tr><td class="k">Encaissé par</td><td>{{ $payment->recorder->name }}</td></tr>
        @endif
    </table>

    <div class="total">Montant réglé <span>{{ $payment->amountLabel() }}</span></div>

    <div class="foot">
        Ce reçu est généré électroniquement et fait foi de paiement. Il peut être vérifié auprès du service Finance de l'U.PA.C
        en communiquant le numéro de reçu {{ $payment->reference }}.<br>
        Émis le {{ now()->format('d/m/Y à H:i') }}.
    </div>
</body>
</html>
