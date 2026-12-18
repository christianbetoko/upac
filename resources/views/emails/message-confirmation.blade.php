@extends('emails.layouts.upac')

@section('title', 'Nous avons bien reçu votre message')
@section('kicker', 'Contact')
@section('preheader', 'Merci de nous avoir écrit. Notre équipe vous répondra dans les meilleurs délais.')
@section('reason', 'Vous recevez cet email car vous avez écrit à l\'U.PA.C depuis le formulaire de contact du site.')

@section('content')
    <p style="margin:0 0 14px;">Bonjour <strong>{{ $contactMessage->first_name }} {{ $contactMessage->last_name }}</strong>,</p>
    <p style="margin:0 0 14px;">Merci d'avoir contacté l'Université Panafricaine du Congo. Votre message a bien été reçu et transmis au service concerné : nous vous répondrons dans les meilleurs délais.</p>

    <p style="margin:18px 0 6px; font-size:12px; font-weight:bold; letter-spacing:1.2px; text-transform:uppercase; color:#7A8699;">Votre message</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr><td style="padding:14px 18px; border-left:4px solid #FDC72F; border-radius:10px; background:#F6F8FB; font-size:14.5px; line-height:1.6; color:#33404F; font-style:italic;">{!! nl2br(e(\Illuminate\Support\Str::limit($contactMessage->message, 1200))) !!}</td></tr>
    </table>

    <x-upac-mail.callout type="info">En attendant, beaucoup de réponses se trouvent déjà dans notre <a href="{{ route('faq') }}" style="color:#0B5A94; font-weight:bold;">foire aux questions</a>. Vous pouvez aussi poser vos questions à <strong>Will</strong>, l'assistant virtuel du site.</x-upac-mail.callout>
@endsection
