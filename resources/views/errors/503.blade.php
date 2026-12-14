@extends('errors.layout')
@section('code', '503')
@section('title', 'Maintenance en cours')
@section('digits')
    5<span>0</span>3
@endsection
@section('kicker', 'Maintenance en cours')
@section('heading')On embellit le site, <em>on revient vite</em>@endsection
@section('message', "Le site de l'UPAC est en cours de mise à jour. Revenez dans quelques minutes : tout sera prêt.")
@section('no_links', '1')
@section('actions')
    <button type="button" class="upac-err-btn" onclick="location.reload()"><i class="ri-refresh-line" aria-hidden="true"></i> Actualiser</button>
@endsection
