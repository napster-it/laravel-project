
@extends('admin.layouts.app')

@section('title', 'Modifier une catégorie')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-warning">
        Modifier la catégorie
    </div>

    <div class="card-body">
        <form action="{{ route('admin.categories.update', $categorie->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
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

            <button type="submit" class="btn btn-success">
                Enregistrer les modifications
            </button>

            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </form>
    </div>
</div>

@endsection
