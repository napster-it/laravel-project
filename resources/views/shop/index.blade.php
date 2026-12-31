@extends('layouts.app')

@section('title', 'Boutique - E-pharma')

@section('content')
    {{-- Mise en page seulement : les couleurs viendront avec la base du style --}}
    <style>
        .boutique { display: grid; grid-template-columns: 220px 1fr; gap: 24px; align-items: start; }
        .filtres label { display: block; margin-bottom: 12px; }
        .filtres input, .filtres select, .filtres button { width: 100%; }
        .grille { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .carte { display: flex; flex-direction: column; border: 1px solid #ddd; border-radius: 8px; padding: 12px; background: white; }
        .image-neutre { height: 110px; display: flex; align-items: center; justify-content: center; background: #eee; border-radius: 6px; }
        .carte form { margin-top: auto; }
        .carte button { width: 100%; }
        @media (max-width: 900px) { .grille { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 600px) { .boutique, .grille { grid-template-columns: 1fr; } }
    </style>

    <h1>Boutique</h1>

    <div class="boutique">
        <aside>
            <form class="filtres" method="GET" action="{{ route('boutique.index') }}">
                <label>
                    Recherche
                    <input type="text" name="q" value="{{ $recherche }}" placeholder="Nom ou principe actif">
                </label>

                <label>
                    Forme
                    <select name="forme">
                        <option value="">Toutes</option>
                        @foreach ($formes as $option)
                            <option value="{{ $option }}" @selected($forme === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Catégorie
                    <select name="categorie">
                        <option value="">Toutes</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}" @selected($categorieId === $categorie->id)>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Prix minimum (DH)
                    <input type="number" name="prix_min" min="0" step="0.01" value="{{ $prixMin ?: '' }}">
                </label>

                <label>
                    Prix maximum (DH)
                    <input type="number" name="prix_max" min="0" step="0.01" value="{{ $prixMax ?: '' }}">
                </label>

                <button type="submit">Filtrer</button>
                <p><a href="{{ route('boutique.index') }}">Réinitialiser</a></p>
            </form>
        </aside>

        <section>
            <div class="grille">
                @forelse ($medicaments as $medicament)
                    <article class="carte">
                        <div class="image-neutre">Pas de photo</div>

                        <h3>
                            <a href="{{ route('boutique.show', $medicament) }}">{{ $medicament->nom }}</a>
                        </h3>
                        <p>{{ $medicament->dosage }} - {{ $medicament->forme }}</p>
                        <p><strong>{{ number_format($medicament->prix, 2, ',', ' ') }} DH</strong></p>

                        @if ($medicament->ordonnance_requise)
                            <p>Ordonnance requise</p>
                        @endif

                        <form method="POST" action="{{ route('panier.store', $medicament) }}">
                            @csrf
                            <input type="hidden" name="quantite" value="1">
                            <button type="submit">Ajouter au panier</button>
                        </form>
                    </article>
                @empty
                    <p>Aucun médicament trouvé.</p>
                @endforelse
            </div>

            {{ $medicaments->links() }}
        </section>
    </div>
@endsection
