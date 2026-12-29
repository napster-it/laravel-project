@extends('layouts.admin')

@section('content')
    <h1>Alertes de stock</h1>

    <h2>Stock faible ({{ $stockFaible->count() }})</h2>
    <table style="width:100%; text-align:left">
        <tr><th>Médicament</th><th>Stock disponible</th><th>Seuil d’alerte</th></tr>
        @forelse($stockFaible as $medicament)
            <tr>
                <td>{{ $medicament->nom }} {{ $medicament->dosage }}</td>
                <td>{{ $medicament->lots->sum('quantite') }}</td>
                <td>{{ $medicament->seuil_alerte }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Aucun médicament en stock faible.</td></tr>
        @endforelse
    </table>

    <h2>Lots qui expirent dans les 90 jours ({{ $lots->count() }})</h2>
    <table style="width:100%; text-align:left">
        <tr><th>Médicament</th><th>Lot</th><th>Péremption</th><th>Quantité</th></tr>
        @forelse($lots as $lot)
            <tr>
                <td>{{ $lot->medicament->nom }} {{ $lot->medicament->dosage }}</td>
                <td>{{ $lot->numero }}</td>
                <td>{{ $lot->date_peremption->format('d/m/Y') }}</td>
                <td>{{ $lot->quantite }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Aucun lot proche de la péremption.</td></tr>
        @endforelse
    </table>
@endsection