
@extends('layouts.admin')

@section('title', 'Ajouter une catégorie')

@section('content')

<div class="carte">
    <div class="titre">
        Ajouter une catégorie
    </div>

    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nom" class="form-label">Nom de la catégorie</label>

                <input
                    type="text"
                    name="nom"
                    id="nom"
                    class="form-control @error('nom') is-invalid @enderror"
                    value="{{ old('nom') }}"
                    placeholder="Exemple : Antibiotiques"
                    required
                >

                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="bouton">
                Enregistrer
            </button>

            <a href="{{ route('admin.categories.index') }}" class="bouton">
                Retour
            </a>
        </form>
    </div>
</div>

@endsection
