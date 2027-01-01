<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-pharma')</title>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/epharma.css') }}" rel="stylesheet">
</head>

<body>

    <header class="entete">
        <div class="barre">
            <a class="logo" href="/">E-pharma</a>

            <form class="recherche" method="GET" action="{{ route('boutique.index') }}">
                <input name="q" aria-label="Rechercher un médicament" placeholder="Nom ou principe actif">
                <button type="submit">Rechercher</button>
            </form>

            <div class="compte">
                @guest
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('register') }}">Inscription</a>
                @endguest
                @auth
                    <span>Bonjour, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Déconnexion</button>
                    </form>
                @endauth
                <a href="/panier">Panier</a>
            </div>
        </div>

        <nav class="menu">
            <a href="/">Accueil</a>
            @if (in_array(auth()->user()?->role, ['admin', 'superadmin']))
                <a href="{{ route('admin.catalogue') }}">Catalogue</a>
                <a href="/admin">Administration</a>
            @else
                <a href="{{ route('boutique.index') }}">Catalogue</a>
            @endif
            @auth
                <a href="{{ route('commandes.index') }}">Mes commandes</a>
                <a href="/mes-livraisons">Mes livraisons</a>
            @endauth
        </nav>
    </header>

<main>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Message d'erreur --}}
        @if(session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
        @endif
        {{-- Erreurs de validation --}}
        @if($errors->any())
            <div class="message error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Contenu des autres pages --}}
        @yield('content')

    </main>

    <footer>
        <p>&copy; {{ date('Y') }} E-pharma. Tous droits réservés.</p>
    </footer>

</body>
</html>
