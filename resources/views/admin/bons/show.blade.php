@extends('layouts.admin')

@section('content')
    <h1>Bon de commande n°{{ $bon->id }}</h1>
    <p>Fournisseur : {{ $bon->fournisseur->nom }}</p>
    <p>Statut : {{ $bon->statut === 'recu' ? 'Reçu' : 'En attente' }}</p>

    <table style="width:100%; text-align:left">
        <tr><th>Médicament</th><th>Quantité</th></tr>
        @foreach($bon->lignes as $ligne)
            <tr>
                <td>{{ $ligne->medicament->nom }} {{ $ligne->medicament->dosage }}</td>
                <td>{{ $ligne->quantite }}</td>
            </tr>
        @endforeach
    </table>
@endsection