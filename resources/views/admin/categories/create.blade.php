
@extends('admin.layouts.app')

@section('title', 'Ajouter une catégorie')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        Ajouter une catégorie
    </div>

    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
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

            <button type="submit" class="btn btn-success">
                Enregistrer
            </button>

            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                Retour
            </a>
        </form>
    </div>
</div>

@endsection
