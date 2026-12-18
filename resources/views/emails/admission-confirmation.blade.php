@extends('emails.layouts.upac')

@section('title', 'Votre dossier est bien enregistré')
@section('kicker', 'Demande d\'admission')
@section('preheader', 'Votre code de dossier : ' . $admission->code . ' — votre carte d\'admission est jointe.')
@section('signature', 'Le Service des Admissions')
@section('reason', 'Vous recevez cet email suite à votre demande d\'admission sur le site de l\'U.PA.C.')

@section('content')
    <p style="margin:0 0 14px;">Bonjour <strong>{{ $admission->first_name }} {{ $admission->last_name }}</strong>,</p>
    <p style="margin:0 0 14px;">Merci de votre intérêt pour l'Université Panafricaine du Congo. Votre demande d'admission a bien été reçue et sera étudiée avec attention.</p>

    <x-upac-mail.code label="Votre code de dossier">{{ $admission->code }}</x-upac-mail.code>

    <x-upac-mail.details :rows="[
        'Filière souhaitée' => $admission->department?->name,
        'Niveau' => $admission->level?->name,
        'Date de la demande' => $admission->created_at?->format('d/m/Y'),
    ]" />

    @if($admission->isPaid())
        <x-upac-mail.callout type="success"><strong>Frais d'inscription réglés</strong> ({{ \App\Models\Admission::feeLabel() }}). Votre dossier est complet et passe à l'étude.</x-upac-mail.callout>
    @elseif($admission->payment_status === 'pending')
        <x-upac-mail.callout type="info"><strong>Paiement en cours de validation</strong> ({{ \App\Models\Admission::feeLabel() }}). Vous recevrez votre reçu dès sa confirmation.</x-upac-mail.callout>
    @else
        <x-upac-mail.callout type="warning">
            <strong>Dernière étape : les frais d'inscription</strong><br>
            Réglez <strong>{{ \App\Models\Admission::feeLabel() }}</strong> pour que votre dossier soit étudié : en ligne par Mobile Money ou carte bancaire, ou au guichet de l'université en indiquant votre code de dossier.
        </x-upac-mail.callout>
        <x-upac-mail.button :url="$admission->paymentUrl()" color="yellow">Payer mes frais en ligne</x-upac-mail.button>
    @endif

    <p style="margin:22px 0 6px; font-weight:bold; color:#001F38;">📎 Votre carte d'admission est jointe</p>
    <p style="margin:0;">Elle contient votre QR code officiel. Conservez-la précieusement : elle vous sera demandée lors de vos démarches à l'université.</p>
@endsection
