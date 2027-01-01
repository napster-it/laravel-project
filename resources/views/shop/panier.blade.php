@extends('layouts.app')

@section('title', 'Mon panier - E-pharma')

@section('content')
    <style>
        .paiement { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start; }
        .bloc { border: 1px solid #ddd; border-radius: 8px; padding: 16px; background: white; margin-bottom: 16px; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; }
        @media (max-width: 700px) { .paiement { grid-template-columns: 1fr; } }
    </style>

    <h1>Mon panier</h1>

    <div class="paiement">
        <div>
            @forelse ($lignes as $ligne)
                <article class="bloc">
                    <h3>{{ $ligne['medicament']->nom }}</h3>

                    @if ($ligne['medicament']->ordonnance_requise)
                        <p>Ordonnance requise</p>
                    @endif

                    <p>Prix : {{ number_format($ligne['medicament']->prix, 2, ',', ' ') }} DH</p>

                    <div class="actions">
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
                    </div>

                    <p>Sous-total : {{ number_format($ligne['sous_total'], 2, ',', ' ') }} DH</p>
                </article>
            @empty
                <p>Votre panier est vide.</p>
            @endforelse
        </div>

        <aside class="bloc">
            <h2>Total : {{ number_format($total, 2, ',', ' ') }} DH</h2>

            @if ($lignes->isNotEmpty())
                <p><a href="{{ route('commandes.create') }}">Passer la commande</a></p>
            @endif

            <p><a href="{{ route('boutique.index') }}">Continuer mes achats</a></p>
        </aside>
    </div>
@endsection
