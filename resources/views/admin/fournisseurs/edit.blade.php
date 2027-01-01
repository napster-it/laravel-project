@extends('layouts.admin')

@section('content')
    <h1>Modifier le fournisseur</h1>

    <form method="POST" action="{{ route('admin.fournisseurs.update', $fournisseur) }}">
        @csrf
        @method('PUT')
        <input name="nom" placeholder="Nom" value="{{ old('nom', $fournisseur->nom) }}" required>
        <input name="telephone" placeholder="Téléphone" value="{{ old('telephone', $fournisseur->telephone) }}">
        <input name="email" type="email" placeholder="E-mail" value="{{ old('email', $fournisseur->email) }}">
        <input name="adresse" placeholder="Adresse" value="{{ old('adresse', $fournisseur->adresse) }}">
        <button type="submit">Enregistrer</button>
    </form>
@endsection