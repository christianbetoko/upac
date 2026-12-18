@extends('emails.layouts.upac')

@section('title', 'Nouveau message depuis le site')
@section('kicker', 'Formulaire de contact')
@section('preheader', $contactMessage->first_name . ' ' . $contactMessage->last_name . ' : ' . \Illuminate\Support\Str::limit($contactMessage->message, 90))
@section('signature', 'Le site upac.ac.cd')
@section('reason', 'Email automatique envoyé par le site de l\'U.PA.C à chaque message du formulaire de contact.')

@section('content')
    @php($emailLink = $contactMessage->email ? new \Illuminate\Support\HtmlString('<a href="mailto:' . e($contactMessage->email) . '" style="color:#0B5A94;">' . e($contactMessage->email) . '</a>') : null)
    <x-upac-mail.details :rows="[
        'Nom' => $contactMessage->first_name . ' ' . $contactMessage->last_name,
        'Email' => $emailLink,
        'Reçu le' => ($contactMessage->created_at ?? now())->format('d/m/Y à H:i'),
    ]" />

    <p style="margin:18px 0 6px; font-size:12px; font-weight:bold; letter-spacing:1.2px; text-transform:uppercase; color:#7A8699;">Message</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr><td style="padding:16px 18px; border-left:4px solid #003A65; border-radius:10px; background:#F6F8FB; font-size:15px; line-height:1.65; color:#1D2733;">{!! nl2br(e($contactMessage->message)) !!}</td></tr>
    </table>

    @if($contactMessage->email)
        <x-upac-mail.button :url="'mailto:' . $contactMessage->email . '?subject=' . rawurlencode('Re : votre message à l\'U.PA.C')">Répondre à {{ $contactMessage->first_name }}</x-upac-mail.button>
    @endif
@endsection
