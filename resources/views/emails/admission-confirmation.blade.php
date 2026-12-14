<!DOCTYPE html>
<html>
<head>
    <title>Confirmation Admission</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Bonjour {{ $admission->first_name }} {{ $admission->last_name }},</h2>
    <p>Votre demande d'admission à l'Université Panafricaine du Congo (U.PA.C) a bien été reçue et est en cours de traitement.</p>
    <p><strong>Votre code d'identification unique est : <span style="color: #0d6efd;">{{ $admission->code }}</span></strong></p>
    <p>Vous trouverez en pièce jointe de ce mail votre carte d'admission contenant un QR Code officiel. Veuillez conserver précieusement ce document.</p>
    @if($admission->isPaid())
        <p style="padding:12px 16px; background:#e9f8ef; border-radius:8px;">✔ Vos frais d'inscription ({{ \App\Models\Admission::feeLabel() }}) sont réglés.</p>
    @elseif($admission->payment_status === 'pending')
        <p style="padding:12px 16px; background:#fff7e0; border-radius:8px;">Votre paiement des frais d'inscription ({{ \App\Models\Admission::feeLabel() }}) est en cours de validation. Vous recevrez un reçu dès sa confirmation.</p>
    @else
        <p style="padding:12px 16px; background:#fff7e0; border-radius:8px;">
            Il vous reste à régler les frais d'inscription de <strong>{{ \App\Models\Admission::feeLabel() }}</strong> pour que votre dossier soit étudié.<br>
            <a href="{{ $admission->paymentUrl() }}" style="display:inline-block; margin-top:10px; padding:10px 20px; border-radius:30px; background:#003A65; color:#fff; text-decoration:none; font-weight:bold;">Payer en ligne</a>
            <br><small>Vous pouvez aussi payer au guichet de l'université en indiquant votre code de dossier.</small>
        </p>
    @endif
    <br>
    <p>Cordialement,<br>Le Service des Admissions<br>U.PA.C</p>
</body>
</html>