@extends('layouts.app')

@section('title', 'Commande - E-pharma')

@section('content')
    <a href="{{ route('commandes.index') }}">Mes commandes</a>

    <h1>Commande n°{{ $vente->id }}</h1>
    <p>Statut : {{ str_replace('_', ' ', $vente->statut) }}</p>

    @foreach ($vente->lignes as $ligne)
        <p>
            {{ $ligne->medicament->nom }} :
            {{ $ligne->quantite }} x {{ number_format($ligne->prix_unitaire, 2, ',', ' ') }} DH
        </p>
    @endforeach

    <h2>Total : {{ number_format($vente->total, 2, ',', ' ') }} DH</h2>
    @if ($vente->ordonnance)
        <p>
            <a href="{{ route('ordonnances.voir', $vente->ordonnance) }}" target="_blank">Mon ordonnance</a> :
            {{ str_replace('_', ' ', $vente->ordonnance->statut) }}
        </p>

        @if ($vente->ordonnance->motif_refus)
            <p>Motif du refus : {{ $vente->ordonnance->motif_refus }}</p>
        @endif
    @endif
    @if ($vente->livraison)
        <p>Adresse : {{ $vente->livraison->adresse }}</p>
        <a href="{{ route('suivi.show', $vente->livraison) }}">Suivre la livraison</a>
    @endif
@endsection
