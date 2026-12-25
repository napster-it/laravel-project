
@extends('admin.layouts.app')

@section('title', 'Modifier un médicament')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-warning">
        Modifier le médicament
    </div>

    <div class="card-body">
        <form action="{{ route('admin.medicaments.update', $medicament->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control"
                       value="{{ old('nom', $medicament->nom) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Catégorie</label>
                <select name="categorie_id" class="form-select" required>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}"
                            {{ old('categorie_id', $medicament->categorie_id) == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Principe actif</label>
                <input type="text" name="principe_actif" class="form-control"
                       value="{{ old('principe_actif', $medicament->principe_actif) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Dosage</label>
                <input type="text" name="dosage" class="form-control"
                       value="{{ old('dosage', $medicament->dosage) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Forme</label>
                <input type="text" name="forme" class="form-control"
                       value="{{ old('forme', $medicament->forme) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prix (DH)</label>
                <input type="number" name="prix" class="form-control"
                       step="0.01" min="0.01"
                       value="{{ old('prix', $medicament->prix) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Seuil d'alerte</label>
                <input type="number" name="seuil_alerte" class="form-control"
                       min="0" value="{{ old('seuil_alerte', $medicament->seuil_alerte) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ordonnance obligatoire ?</label>
                <select name="ordonnance_requise" class="form-select" required>
                    <option value="0" {{ !$medicament->ordonnance_requise ? 'selected' : '' }}>Non</option>
                    <option value="1" {{ $medicament->ordonnance_requise ? 'selected' : '' }}>Oui</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                Enregistrer les modifications
            </button>

            <a href="{{ route('admin.medicaments.index') }}" class="btn btn-secondary">
                Retour
            </a>
        </form>
    </div>
</div>

@endsection
