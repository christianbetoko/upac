@php($event = $participant->event)
<!DOCTYPE html>
<html>
<head>
    <title>Confirmation d'inscription - U.PA.C</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Bonjour {{ $participant->first_name }} {{ $participant->last_name }},</h2>
    <p>Votre inscription à l'événement <strong>{{ $event->title }}</strong> organisé par l'Université Panafricaine du Congo (U.PA.C) est confirmée.</p>

    <p><strong>Votre référence d'inscription : <span style="color: #0d6efd;">{{ $participant->reference }}</span></strong></p>

    <table cellpadding="6" style="border-collapse: collapse;">
        @if($event->event_date)
        <tr><td><strong>Date</strong></td><td>{{ $event->event_date->translatedFormat('l d F Y') }}</td></tr>
        @endif
        @if($event->timeRange())
        <tr><td><strong>Horaire</strong></td><td>{{ $event->timeRange() }}</td></tr>
        @endif
        <tr><td><strong>Lieu</strong></td><td>{{ $event->placeLabel() }}</td></tr>
        @if($event->is_online && $event->online_link)
        <tr><td><strong>Lien</strong></td><td><a href="{{ $event->online_link }}">{{ $event->online_link }}</a></td></tr>
        @endif
        @if($participant->payment_status === 'paid')
        <tr><td><strong>Montant payé</strong></td><td>{{ $participant->amount_paid }} {{ $event->money }}</td></tr>
        @endif
    </table>

    <p>Veuillez présenter cette référence à l'accueil le jour de l'événement.</p>
    <p><a href="{{ route('event-details', $event->slug) }}">Voir les détails de l'événement</a></p>
    <br>
    <p>Cordialement,<br>L'équipe U.PA.C</p>
</body>
</html>
