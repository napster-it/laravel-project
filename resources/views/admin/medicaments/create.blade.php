
@extends('admin.layouts.app')

@section('title', 'Ajouter un médicament')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        Ajouter un médicament
    </div>

    <div class="card-body">
        <form action="{{ route('admin.medicaments.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control"
                       value="{{ old('nom') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Catégorie</label>
                <select name="categorie_id" class="form-select" required>
                    <option value="">Choisir une catégorie</option>

                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}"
                            {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Principe actif</label>
                <input type="text" name="principe_actif" class="form-control"
                       value="{{ old('principe_actif') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Dosage</label>
                <input type="text" name="dosage" class="form-control"
                       value="{{ old('dosage') }}" placeholder="500 mg" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Forme</label>
                <select name="forme" class="form-select" required>
                    <option value="">Choisir une forme</option>
                    <option value="Comprimé">Comprimé</option>
                    <option value="Gélule">Gélule</option>
                    <option value="Sirop">Sirop</option>
                    <option value="Crème">Crème</option>
                    <option value="Injection">Injection</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Prix (DH)</label>
                <input type="number" name="prix" class="form-control"
                       step="0.01" min="0.01" value="{{ old('prix') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Seuil d'alerte</label>
                <input type="number" name="seuil_alerte" class="form-control"
                       min="0" value="{{ old('seuil_alerte', 0) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ordonnance obligatoire ?</label>
                <select name="ordonnance_requise" class="form-select" required>
                    <option value="0">Non</option>
                    <option value="1">Oui</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                Enregistrer
            </button>

            <a href="{{ route('admin.medicaments.index') }}" class="btn btn-secondary">
                Retour
            </a>
        </form>
    </div>
</div>

@endsection
