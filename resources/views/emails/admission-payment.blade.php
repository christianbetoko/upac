@extends('emails.layouts.upac')

@php($amount = number_format((float) $admission->amount_paid, 2, ',', ' ') . ' ' . $admission->payment_currency)

@section('title', 'Paiement confirmé, merci !')
@section('kicker', 'Frais d\'inscription')
@section('preheader', 'Nous avons bien reçu ' . $amount . ' pour le dossier ' . $admission->code . '. Votre reçu est joint.')
@section('signature', 'Le Service des Admissions')
@section('reason', 'Vous recevez cet email suite au paiement de vos frais d\'inscription à l\'U.PA.C.')

@section('content')
    <p style="margin:0 0 14px;">Bonjour <strong>{{ $admission->first_name }} {{ $admission->last_name }}</strong>,</p>
    <p style="margin:0 0 14px;">Nous avons bien reçu le paiement de vos frais d'inscription. Merci de votre confiance !</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0;">
        <tr>
            <td align="center" bgcolor="#ECFDF3" style="padding:22px; border-radius:14px; background:#ECFDF3;">
                <div style="display:inline-block; width:44px; height:44px; line-height:44px; border-radius:50%; background:#12B76A; color:#FFFFFF; font-size:22px; font-weight:bold;">✔</div>
                <div style="margin-top:10px; font-size:12px; font-weight:bold; letter-spacing:1.2px; text-transform:uppercase; color:#05603A;">Montant réglé</div>
                <div style="font-family: Georgia, 'Times New Roman', serif; font-size:30px; font-weight:bold; color:#054F31;">{{ $amount }}</div>
            </td>
        </tr>
    </table>

    <x-upac-mail.details :rows="[
        'Dossier' => $admission->code,
        'Moyen de paiement' => \App\Models\Admission::PAYMENT_METHODS[$admission->payment_method] ?? null,
        'N° de transaction' => $admission->order_number,
        'Date' => $admission->paid_at?->format('d/m/Y à H:i'),
    ]" />

    <p style="margin:0 0 10px;">Votre dossier est désormais complet côté paiement et sera étudié par le Service des Admissions. Vous serez informé(e) de la suite par email.</p>
    <p style="margin:0;"><strong style="color:#001F38;">📎 Votre reçu officiel est joint</strong> à cet email au format PDF.</p>
@endsection
