@extends('emails.layouts.upac')

@php($event = $participant->event)

@section('title', 'Votre inscription est confirmée')
@section('kicker', 'Événement')
@section('preheader', $event->title . ' — votre référence : ' . $participant->reference)
@section('reason', 'Vous recevez cet email suite à votre inscription à un événement de l\'U.PA.C.')

@section('content')
    @php($onlineLink = $event->is_online && $event->online_link ? new \Illuminate\Support\HtmlString('<a href="' . e($event->online_link) . '" style="color:#0B5A94;">Rejoindre en ligne</a>') : null)
    <p style="margin:0 0 14px;">Bonjour <strong>{{ $participant->first_name }} {{ $participant->last_name }}</strong>,</p>
    <p style="margin:0 0 6px;">Nous avons le plaisir de confirmer votre inscription à :</p>
    <p style="margin:0 0 14px; font-family: Georgia, 'Times New Roman', serif; font-size:20px; font-weight:bold; line-height:1.35; color:#001F38;">{{ $event->title }}</p>

    <x-upac-mail.details :rows="[
        'Date' => $event->event_date?->translatedFormat('l d F Y'),
        'Horaire' => $event->timeRange(),
        'Lieu' => $event->placeLabel(),
        'Lien de connexion' => $onlineLink,
        'Montant payé' => $participant->payment_status === 'paid' ? $participant->amount_paid . ' ' . $event->money : null,
    ]" />

    <x-upac-mail.code label="Votre référence d'inscription">{{ $participant->reference }}</x-upac-mail.code>

    <p style="margin:0;">Présentez cette référence à l'accueil le jour de l'événement.@if($participant->payment_status === 'paid') Votre reçu de paiement est joint à cet email.@endif</p>

    <x-upac-mail.button :url="route('event-details', $event->slug)">Voir les détails de l'événement</x-upac-mail.button>
@endsection
