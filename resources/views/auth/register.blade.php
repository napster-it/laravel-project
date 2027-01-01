
@extends('layouts.app')

@section('title', 'Inscription - E-pharma')

@section('content')

<div class="register-container">

    <h1>Créer un compte</h1>
    <p>Bienvenue sur E-pharma ! Inscrivez-vous pour continuer.</p>

    <form action="{{ route('register.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label for="name">Nom complet</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Entrez votre nom complet"
                required
                maxlength="255"
            >
        </div>

        <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="exemple@email.com"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimum 8 caractères"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                Confirmer le mot de passe
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirmez votre mot de passe"
                required
            >
        </div>

        <button type="submit">S'inscrire</button>

    </form>

    <p class="login-link">
        Vous avez déjà un compte ?
        <a href="{{ route('login') }}">Connectez-vous</a>
    </p>

</div>

@endsection
