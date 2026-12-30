@extends('layouts.admin')

@section('content')
    <h1>Tableau de bord</h1>

    <h2>Ventes du jour</h2>
    <p>{{ $nombre }} vente(s) validée(s) pour {{ number_format($montant, 2, ',', ' ') }} DH</p>
    <p><a href="/admin/commandes">{{ $enAttente }} commande(s) en attente</a></p>

    <h2>Meilleurs produits (30 derniers jours)</h2>
    <table style="width:100%; text-align:left">
        <tr><th>Médicament</th><th>Quantité vendue</th></tr>
        @forelse($meilleurs as $ligne)
            <tr>
                <td>{{ $ligne->medicament->nom }} {{ $ligne->medicament->dosage }}</td>
                <td>{{ $ligne->total }}</td>
            </tr>
        @empty
            <tr><td colspan="2">Aucune vente validée sur la période.</td></tr>
        @endforelse
    </table>

    <h2>Produits à risque</h2>
    <p>
        <a href="/admin/stock/alertes">
            {{ $stockFaible->count() }} médicament(s) en stock faible,
            {{ $lots->count() }} lot(s) proche(s) de la péremption
        </a>
    </p>
@endsection