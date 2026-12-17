<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Reçu de paiement</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2 style="color:#003A65;">Bonjour {{ $admission->first_name }} {{ $admission->last_name }},</h2>
    <p>Nous avons bien reçu le paiement de vos frais d'inscription à l'Université Panafricaine du Congo. Merci !</p>
    <table cellpadding="8" cellspacing="0" style="border-collapse: collapse; border: 1px solid #e5e5e5; margin: 16px 0;">
        <tr><td style="background:#F6F4EE;"><strong>Dossier</strong></td><td>{{ $admission->code }}</td></tr>
        <tr><td style="background:#F6F4EE;"><strong>Montant</strong></td><td>{{ number_format((float) $admission->amount_paid, 2, ',', ' ') }} {{ $admission->payment_currency }}</td></tr>
        <tr><td style="background:#F6F4EE;"><strong>Moyen de paiement</strong></td><td>{{ \App\Models\Admission::PAYMENT_METHODS[$admission->payment_method] ?? '—' }}</td></tr>
        @if($admission->order_number)
            <tr><td style="background:#F6F4EE;"><strong>N° de transaction</strong></td><td>{{ $admission->order_number }}</td></tr>
        @endif
        <tr><td style="background:#F6F4EE;"><strong>Date</strong></td><td>{{ $admission->paid_at?->format('d/m/Y à H:i') }}</td></tr>
    </table>
    <p>Votre dossier est désormais complet côté paiement et sera étudié par le Service des Admissions. Votre reçu officiel est joint à cet email au format PDF.</p>
    <p>Cordialement,<br>Le Service des Admissions<br>U.PA.C</p>
</body>
</html>
