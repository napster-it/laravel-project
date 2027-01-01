@extends('layouts.admin')

@section('content')
    <h1>Nouveau bon de commande</h1>

    <form method="POST" action="{{ route('admin.bons.store') }}">
        @csrf
        <p>
            <select name="fournisseur_id" required>
                <option value="">Choisir un fournisseur</option>
                @foreach($fournisseurs as $fournisseur)
                    <option value="{{ $fournisseur->id }}" @selected(old('fournisseur_id') == $fournisseur->id)>{{ $fournisseur->nom }}</option>
                @endforeach
            </select>
        </p>

        @for($i = 0; $i < 5; $i++)
            <p>
                <select name="lignes[{{ $i }}][medicament_id]">
                    <option value="">Médicament</option>
                    @foreach($medicaments as $medicament)
                        <option value="{{ $medicament->id }}" @selected(old("lignes.$i.medicament_id") == $medicament->id)>{{ $medicament->nom }} {{ $medicament->dosage }}</option>
                    @endforeach
                </select>
                <input type="number" name="lignes[{{ $i }}][quantite]" min="1" max="10000" placeholder="Quantité" value="{{ old("lignes.$i.quantite") }}">
            </p>
        @endfor

        <button type="submit">Créer le bon</button>
    </form>
@endsection