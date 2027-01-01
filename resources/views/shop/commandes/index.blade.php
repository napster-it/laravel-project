@extends('layouts.app')

@section('title', 'Mes commandes - E-pharma')

@section('content')
    <h1>Mes commandes</h1>

    @forelse ($ventes as $vente)
        <p>
            <a href="{{ route('commandes.show', $vente) }}">Commande n°{{ $vente->id }}</a>
            du {{ $vente->created_at->format('d/m/Y') }} :
            {{ number_format($vente->total, 2, ',', ' ') }} DH ({{ ['en_attente' => 'En attente', 'validee' => 'Validée', 'annulee' => 'Annulée'][$vente->statut] ?? $vente->statut }})
        </p>
    @empty
        <p>Vous n'avez pas encore de commande.</p>
    @endforelse
@endsection
