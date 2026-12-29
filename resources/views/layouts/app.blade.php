
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-pharma')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #263238;
        }

        header {
            background: #087f70;
            color: white;
            padding: 18px 7%;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
            min-height: 65vh;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #e8eeee;
        }
    </style>
</head>

<body>

    <header>
        <div class="navbar">
            <div class="logo">E-PHARMA</div>
<nav>
    <a href="/">Accueil</a>
    @if (auth()->user()?->role === 'admin' || auth()->user()?->role === 'superadmin')
        <a href="{{ route('admin.catalogue') }}">Catalogue</a>
    @else
        <a href="{{ route('boutique.index') }}">Catalogue</a>
    @endif
    <a href="/panier">Panier</a> @auth <a href="/mes-livraisons">Mes livraisons</a> @endauth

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
</nav>

        </div>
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
         @if(session('error'))
        <div class="alert alert-danger">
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
