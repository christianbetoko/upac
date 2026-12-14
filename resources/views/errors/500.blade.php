@extends('errors.layout')
@section('code', '500')
@section('title', 'Erreur du serveur')
@section('digits')
    5<span>0</span>0
@endsection
@section('kicker', 'Incident technique')
@section('heading')Un souci technique <em>de notre côté</em>@endsection
@section('message', "Notre équipe a été prévenue et travaille à le corriger. Réessayez dans quelques instants.")
@section('actions')
    <button type="button" class="upac-err-btn" onclick="location.reload()"><i class="ri-refresh-line" aria-hidden="true"></i> Réessayer</button>
    <a class="upac-err-btn is-ghost" href="{{ url('/') }}"><i class="ri-home-5-line" aria-hidden="true"></i> Accueil</a>
@endsection
