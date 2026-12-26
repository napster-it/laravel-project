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
@endsection
