@extends('layouts.app')

@section('title', 'Mes livraisons')

@section('content')
    <h1>Mes livraisons</h1>

    @forelse($livraisons as $livraison)
        <p>
            <a href="{{ route('suivi.show', $livraison) }}">Commande n°{{ $livraison->vente_id }}</a>
            : {{ \App\Models\Livraison::STATUTS[$livraison->statut] }}
        </p>
    @empty
        <p>Vous n'avez aucune livraison.</p>
    @endforelse
@endsection