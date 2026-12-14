@extends('errors.layout')
@section('code', '429')
@section('title', 'Trop de demandes')
@section('digits')
    4<span>2</span>9
@endsection
@section('kicker', 'Un peu de patience')
@section('heading')Trop de demandes <em>en peu de temps</em>@endsection
@section('message', "Patientez une minute avant de réessayer. Cette protection évite les abus sur le site.")
