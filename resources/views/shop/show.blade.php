@extends('layouts.app')

@section('title', $medicament->nom . ' - E-pharma')

@section('content')
    <a href="{{ route('boutique.index') }}">Retour à la boutique</a>

    <h1>{{ $medicament->nom }}</h1>

    <p>Catégorie : {{ $medicament->categorie->nom }}</p>
    <p>Principe actif : {{ $medicament->principe_actif }}</p>
    <p>Dosage : {{ $medicament->dosage }}</p>
    <p>Forme : {{ $medicament->forme }}</p>
    <p><strong>{{ number_format($medicament->prix, 2, ',', ' ') }} DH</strong></p>

    @if ($medicament->ordonnance_requise)
        <p>Une ordonnance est nécessaire pour ce médicament.</p>
    @endif
        <form method="POST" action="{{ route('panier.store', $medicament) }}">
        @csrf
        <input type="number" name="quantite" value="1" min="1" max="100">
        <button type="submit">Ajouter au panier</button>
    </form>
    <h2>Médicaments équivalents</h2>
<ul>
    @forelse ($medicament->equivalents() as $equivalent)
        <li>
            <a href="{{ route('boutique.show', $equivalent) }}">{{ $equivalent->nom }}</a>
            : {{ number_format($equivalent->prix, 2, ',', ' ') }} DH
        </li>
    @empty
        <li>Aucun équivalent disponible.</li>
    @endforelse
</ul>
@endsection
