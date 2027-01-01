@extends('layouts.app')

@section('title', 'Boutique - E-pharma')

@section('content')
    <h1>Boutique</h1>

    <div class="catalogue">
        <aside class="carte">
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
                       @if ($medicament->image)
    <img src="{{ asset('storage/' . $medicament->image) }}" alt="{{ $medicament->nom }}" style="width:100%; height:110px; object-fit:contain">
@else
    <div class="image-neutre">Pas de photo</div>
@endif

                        <h3>
                            <a href="{{ route('boutique.show', $medicament) }}">{{ $medicament->nom }}</a>
                        </h3>
                        <p>{{ $medicament->dosage }} - {{ $medicament->forme }}</p>
                        <p class="prix"><strong>{{ number_format($medicament->prix, 2, ',', ' ') }} DH</strong></p>

                        @if ($medicament->ordonnance_requise)
                            <p><span class="badge">Ordonnance requise</span></p>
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
