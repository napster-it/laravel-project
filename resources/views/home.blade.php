@extends('layouts.app')

@section('title', 'Accueil - E-pharma')

@section('content')

<div style="text-align:center; padding:50px 20px;">

    <h1>Bienvenue sur E-pharma</h1>

    <p>Votre pharmacie en ligne.</p>

    @auth
        <h2>Bonjour, {{ auth()->user()->name }} !</h2>
        <p>Vous êtes connecté à votre compte.</p>
    @else
        <p>Connectez-vous ou créez votre compte pour continuer.</p>

        <a href="{{ route('login') }}">Se connecter</a>
        |
        <a href="{{ route('register') }}">S'inscrire</a>
    @endauth

</div>

@endsection
