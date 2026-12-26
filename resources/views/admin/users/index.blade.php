@extends('layouts.admin')

@section('title', 'Gestion des administrateurs - E-pharma')

@section('content')

<h1>Gestion des administrateurs</h1>

<p>Bienvenue dans l'espace de gestion des administrateurs.</p>

<hr>

<h2>Créer un administrateur</h2>

<form action="{{ route('admin.users.store') }}" method="POST">
    @csrf

    <div>
        <label for="name">Nom complet</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >
    </div>

    <br>

    <div>
        <label for="email">Adresse e-mail</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >
    </div>

    <br>

    <div>
        <label for="password">Mot de passe</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >
    </div>

    <br>

    <div>
        <label for="password_confirmation">
            Confirmer le mot de passe
        </label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
        >
    </div>

    <br>

    <button type="submit">Créer l'administrateur</button>
</form>

<hr>

<h2>Liste des administrateurs</h2>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse($admins as $admin)

            <tr>
                <td>{{ $admin->id }}</td>
                <td>{{ $admin->name }}</td>
                <td>{{ $admin->email }}</td>
                <td>{{ $admin->role }}</td>

                <td>
                    <form
                        action="{{ route('admin.users.destroy', $admin) }}"
                        method="POST"
                        onsubmit="return confirm('Voulez-vous vraiment supprimer cet administrateur ?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="5">
                    Aucun administrateur enregistré.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

@endsection
