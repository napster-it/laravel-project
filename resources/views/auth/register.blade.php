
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

<style>
    .register-container {
        max-width: 480px;
        margin: 30px auto;
        padding: 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .register-container h1 {
        text-align: center;
        color: #087f70;
    }

    .register-container > p {
        text-align: center;
        color: #64748b;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-weight: bold;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 15px;
    }

    .register-container button {
        width: 100%;
        padding: 13px;
        background: #087f70;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }

    .register-container button:hover {
        background: #06685d;
    }

    .login-link {
        margin-top: 20px;
        text-align: center;
    }

    .login-link a {
        color: #087f70;
        font-weight: bold;
    }
</style>

@endsection
