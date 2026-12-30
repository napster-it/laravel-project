@extends('layouts.app')

@section('title', 'Suivi de livraison')

@section('content')
    <h1>Commande n°{{ $livraison->vente_id }}</h1>
    <p>Adresse : {{ $livraison->adresse }}</p>

    <ol>
        @foreach(\App\Models\Livraison::STATUTS as $cle => $libelle)
            <li>@if($cle === $livraison->statut) <strong>{{ $libelle }} (statut actuel)</strong> @else {{ $libelle }} @endif</li>
        @endforeach
    </ol>

    <ul>
        @foreach($livraison->vente->lignes as $ligne)
            <li>{{ $ligne->medicament->nom }} x {{ $ligne->quantite }}</li>
        @endforeach
    </ul>

    <p>Total : {{ number_format($livraison->vente->total, 2, ',', ' ') }} DH</p>

    @if($livraison->vente->statut === 'validee') <p><a href="{{ route('factures.telecharger', $livraison->vente) }}">Télécharger la facture</a></p> @endif
@endsection