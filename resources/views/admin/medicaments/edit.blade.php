
@extends('layouts.admin')

@section('title', 'Modifier un médicament')

@section('content')

<div class="carte">
    <div class="titre">
        Modifier le médicament
    </div>

    <div class="card-body">
        <form action="{{ route('admin.medicaments.update', $medicament->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control"
                       value="{{ old('nom', $medicament->nom) }}" required>
            </div>

            <div class="form-group">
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

            <div class="form-group">
                <label class="form-label">Principe actif</label>
                <input type="text" name="principe_actif" class="form-control"
                       value="{{ old('principe_actif', $medicament->principe_actif) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Dosage</label>
                <input type="text" name="dosage" class="form-control"
                       value="{{ old('dosage', $medicament->dosage) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Forme</label>
                <input type="text" name="forme" class="form-control"
                       value="{{ old('forme', $medicament->forme) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Prix (DH)</label>
                <input type="number" name="prix" class="form-control"
                       step="0.01" min="0.01"
                       value="{{ old('prix', $medicament->prix) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Seuil d'alerte</label>
                <input type="number" name="seuil_alerte" class="form-control"
                       min="0" value="{{ old('seuil_alerte', $medicament->seuil_alerte) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Ordonnance obligatoire ?</label>
                <select name="ordonnance_requise" class="form-select" required>
                    <option value="0" {{ !$medicament->ordonnance_requise ? 'selected' : '' }}>Non</option>
                    <option value="1" {{ $medicament->ordonnance_requise ? 'selected' : '' }}>Oui</option>
                </select>
            </div>
            <div class="form-group">
    <label>Photo (JPG, PNG ou WEBP, 2 Mo maximum)</label>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
</div>

            <button type="submit" class="bouton">
                Enregistrer les modifications
            </button>

            <a href="{{ route('admin.medicaments.index') }}" class="bouton">
                Retour
            </a>
        </form>
    </div>
</div>

@endsection
