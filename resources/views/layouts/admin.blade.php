
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration - E-pharma')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263238;
        }

        header {
            background: #263746;
            color: white;
            padding: 20px 7%;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        nav a:hover {
            color: #5eead4;
        }

        main {
            max-width: 1200px;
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
            background: #e2e8f0;
        }
    </style>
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
                <a href="/admin/commandes">Commandes</a>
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
