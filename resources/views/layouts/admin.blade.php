
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration - E-pharma')</title>
    <link href="{{ asset('css/epharma.css') }}" rel="stylesheet">
</head>

<body>

    <header>
        <div class="navbar">
            <div class="logo">E-PHARMA | ADMIN</div>

            <nav>
                <a href="/admin">Dashboard</a>
                <a href="/admin/users">Utilisateurs</a> <a href="/admin/livraisons">Livraisons</a>
                @if(auth()->user()?->role === 'superadmin') <a href="/admin/journal">Journal</a> @endif
                <a href="/admin/categories">Catégories</a>
                <a href="/admin/medicaments">Médicaments</a>
                <a href="/admin/comptoir">Comptoir</a>
                <a href="/admin/stock/alertes">Alertes stock</a>
                <a href="/admin/fournisseurs">Fournisseurs</a>
                <a href="/admin/bons">Bons de commande</a>
                <a href="/">Site public</a>
            </nav>
        </div>
    </header>

    <main>

        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
        @endif


        @if($errors->any())

            <div class="message error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        <p>&copy; {{ date('Y') }} E-pharma - Administration</p>
    </footer>

</body>
</html>
