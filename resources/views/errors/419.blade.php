@extends('errors.layout')
@section('code', '419')
@section('title', 'Session expirée')
@section('digits')
    4<span>1</span>9
@endsection
@section('kicker', 'Session expirée')
@section('heading')La page est restée ouverte <em>trop longtemps</em>@endsection
@section('message', "Pour votre sécurité, la session a expiré. Rechargez la page puis renvoyez votre formulaire.")
@section('actions')
    <button type="button" class="upac-err-btn" onclick="history.length > 1 ? history.back() : location.assign('{{ url('/') }}')"><i class="ri-refresh-line" aria-hidden="true"></i> Revenir au formulaire</button>
    <a class="upac-err-btn is-ghost" href="{{ url('/') }}"><i class="ri-home-5-line" aria-hidden="true"></i> Accueil</a>
@endsection
