@extends('layouts.app')

@section('title', 'Mes commandes - E-pharma')

@section('content')
    <h1>Mes commandes</h1>

    @if ($ventes->isEmpty())
        <p>Vous n'avez pas encore de commande.</p>
    @else
        <table>
            <tr>
                <th>Commande</th>
                <th>Date</th>
                <th>Total</th>
                <th>Statut</th>
            </tr>
            @foreach ($ventes as $vente)
                <tr>
                    <td><a href="{{ route('commandes.show', $vente) }}">Commande n°{{ $vente->id }}</a></td>
                    <td>{{ $vente->created_at->format('d/m/Y') }}</td>
                    <td>{{ number_format($vente->total, 2, ',', ' ') }} DH</td>
                    <td><span class="badge">{{ ['en_attente' => 'En attente', 'validee' => 'Validée', 'annulee' => 'Annulée'][$vente->statut] ?? $vente->statut }}</span></td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
