
@extends('layouts.admin')

@section('title', 'Modifier une catégorie')

@section('content')

<div class="carte">
    <div class="titre">
        Modifier la catégorie
    </div>

    <div class="card-body">
        <form action="{{ route('admin.categories.update', $categorie->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nom" class="form-label">Nom de la catégorie</label>

                <input
                    type="text"
                    name="nom"
                    id="nom"
                    class="form-control"
                    value="{{ old('nom', $categorie->nom) }}"
                    required
                >
            </div>

            <button type="submit" class="bouton">
                Enregistrer les modifications
            </button>

            <a href="{{ route('admin.categories.index') }}" class="bouton">
                Annuler
            </a>
        </form>
    </div>
</div>

@endsection
