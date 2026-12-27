@extends('layouts.app')

@section('title', 'Mon panier - E-pharma')

@section('content')
    <h1>Mon panier</h1>

    @forelse ($lignes as $ligne)
        <article>
            <h3>{{ $ligne['medicament']->nom }}</h3>
                        @if ($ligne['medicament']->ordonnance_requise)
                <p>Ordonnance requise</p>
            @endif
            <p>Prix : {{ number_format($ligne['medicament']->prix, 2, ',', ' ') }} DH</p>

            <form method="POST" action="{{ route('panier.update', $ligne['medicament']) }}">
                @csrf
                @method('PATCH')
                <input type="number" name="quantite" value="{{ $ligne['quantite'] }}" min="1" max="100">
                <button type="submit">Modifier</button>
            </form>

            <form method="POST" action="{{ route('panier.destroy', $ligne['medicament']) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Retirer</button>
            </form>

            <p>Sous-total : {{ number_format($ligne['sous_total'], 2, ',', ' ') }} DH</p>
        </article>
    @empty
        <p>Votre panier est vide.</p>
    @endforelse

    <h2>Total : {{ number_format($total, 2, ',', ' ') }} DH</h2>
        @if ($lignes->isNotEmpty())
        <p><a href="{{ route('commandes.create') }}">Passer la commande</a></p>
    @endif

    <a href="{{ route('boutique.index') }}">Continuer mes achats</a>
@endsection
