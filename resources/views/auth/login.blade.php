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

<style>
    .login-container {
        max-width: 450px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .login-container h1 {
        text-align: center;
        color: #087f70;
    }

    .login-container > p {
        text-align: center;
        color: #64748b;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 15px;
    }

    .login-container button {
        width: 100%;
        padding: 13px;
        background: #087f70;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }

    .login-container button:hover {
        background: #06685d;
    }

    .register-link {
        margin-top: 20px;
        text-align: center;
    }

    .register-link a {
        color: #087f70;
        font-weight: bold;
        text-decoration: none;
    }
</style>

@endsection
