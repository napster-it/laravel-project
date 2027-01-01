@extends('layouts.app')

@section('title', 'Connexion - E-pharma')

@section('content')

<div class="login-container">

    <h1>Bienvenue sur E-pharma</h1>
    <p>Connectez-vous à votre compte.</p>

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label for="email">Adresse e-mail</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="exemple@email.com"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Votre mot de passe"
                required
            >
        </div>

        <button type="submit">Se connecter</button>

    </form>

    <p class="register-link">
        Vous n'avez pas encore de compte ?
        <a href="{{ route('register') }}">Créer un compte</a>
    </p>

</div>

@endsection
