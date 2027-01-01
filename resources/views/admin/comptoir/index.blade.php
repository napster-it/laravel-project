@extends('layouts.admin')

@section('title', 'Comptoir - E-pharma')

@section('content')
    <h1>Vente au comptoir</h1>

    <form method="POST" action="{{ route('admin.comptoir.store') }}">
        @csrf

        @for ($i = 0; $i < 5; $i++)
            <p>
                <select name="lignes[{{ $i }}][medicament_id]">
                    <option value="">-- Médicament --</option>
                    @foreach ($medicaments as $medicament)
                        <option value="{{ $medicament->id }}" @selected(old("lignes.$i.medicament_id") == $medicament->id)>
                            {{ $medicament->nom }} {{ $medicament->dosage }}
                            - {{ number_format($medicament->prix, 2, ',', ' ') }} DH
                            {{ $medicament->ordonnance_requise ? '(ordonnance)' : '' }}
                        </option>
                    @endforeach
                </select>
                <input type="number" name="lignes[{{ $i }}][quantite]" value="{{ old("lignes.$i.quantite", 1) }}" min="1" max="100">
            </p>
        @endfor

        <p>
            <label>
                <input type="checkbox" name="ordonnance_verifiee" value="1">
                Ordonnance vérifiée
            </label>
        </p>

        <button type="submit">Enregistrer la vente</button>
    </form>

    <h2>Dernières ventes au comptoir</h2>

    @forelse ($ventes as $vente)
        <article>
            <h3>Vente n°{{ $vente->id }} : {{ number_format($vente->total, 2, ',', ' ') }} DH</h3>
            <<p>Statut : {{ ['en_attente' => 'En attente', 'validee' => 'Validée', 'annulee' => 'Annulée'][$vente->statut] ?? $vente->statut }}</p>
            <ul>
                @foreach ($vente->lignes as $ligne)
                    <li>{{ $ligne->quantite }} x {{ $ligne->medicament->nom }}</li>
                @endforeach
            </ul>

            @if ($vente->statut === 'validee')
                <a href="{{ route('factures.telecharger', $vente) }}">Facture PDF</a>

                <form method="POST" action="{{ route('admin.commandes.annuler', $vente) }}"
                      onsubmit="return confirm('Annuler cette vente ?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Annuler la vente</button>
                </form>
            @endif
        </article>
    @empty
        <p>Aucune vente au comptoir.</p>
    @endforelse
@endsection
