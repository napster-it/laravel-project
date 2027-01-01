@extends('layouts.admin')

@section('content')
    <h1>Fournisseurs</h1>

    <form method="POST" action="{{ route('admin.fournisseurs.store') }}">
        @csrf
        <input name="nom" placeholder="Nom" value="{{ old('nom') }}" required>
        <input name="telephone" placeholder="Téléphone" value="{{ old('telephone') }}">
        <input name="email" type="email" placeholder="E-mail" value="{{ old('email') }}">
        <input name="adresse" placeholder="Adresse" value="{{ old('adresse') }}">
        <button type="submit">Ajouter</button>
    </form>

    <table style="width:100%; text-align:left">
        <tr><th>Nom</th><th>Téléphone</th><th>E-mail</th><th>Adresse</th><th></th></tr>
        @forelse($fournisseurs as $fournisseur)
            <tr>
                <td>{{ $fournisseur->nom }}</td>
                <td>{{ $fournisseur->telephone }}</td>
                <td>{{ $fournisseur->email }}</td>
                <td>{{ $fournisseur->adresse }}</td>
                <td><a href="{{ route('admin.fournisseurs.edit', $fournisseur) }}">Modifier</a></td>
            </tr>
        @empty
            <tr><td colspan="5">Aucun fournisseur.</td></tr>
        @endforelse
    </table>
@endsection