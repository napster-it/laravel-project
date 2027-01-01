@extends('layouts.app')

@section('title', 'Accueil - E-pharma')

@section('content')
    <section class="hero">
        <h1>Votre pharmacie en ligne de confiance</h1>
        <p>Commandez vos produits de santé et suivez votre livraison.</p>

        <form class="recherche hero-recherche" method="GET" action="{{ route('boutique.index') }}">
            <input name="q" aria-label="Rechercher un médicament" placeholder="Rechercher un médicament">
            <button type="submit">Rechercher</button>
        </form>
    </section>

    <div class="grille avantages">
        <div class="carte"><strong>Livraison suivie</strong><span>Chaque étape est visible</span></div>
        <div class="carte"><strong>Ordonnances contrôlées</strong><span>Vérifiées avant validation</span></div>
        <div class="carte"><strong>Stock suivi par lot</strong><span>Aucun lot périmé vendu</span></div>
        <div class="carte"><strong>Facture vérifiable</strong><span>PDF avec QR code</span></div>
    </div>

    @if($categories->isNotEmpty())
        <h2 class="titre">Catégories</h2>
        <div class="grille">
            @foreach($categories as $categorie)
                <a class="carte categorie" href="{{ route('boutique.index', ['categorie' => $categorie->id]) }}">
                    <span class="pastille">{{ mb_substr($categorie->nom, 0, 1) }}</span>
                    <strong>{{ $categorie->nom }}</strong>
                </a>
            @endforeach
        </div>
    @endif

    @if($produits->isNotEmpty())
        <h2 class="titre">Nouveaux produits</h2>
        <div class="grille">
            @foreach($produits as $produit)
                <div class="carte produit">
                    <strong>{{ $produit->nom }}</strong>
                    <span>{{ $produit->dosage }} - {{ $produit->forme }}</span>
                    <strong class="prix">{{ number_format($produit->prix, 2, ',', ' ') }} DH</strong>
                    <a class="bouton" href="{{ route('boutique.show', $produit) }}">Voir le produit</a>
                </div>
            @endforeach
        </div>
    @endif
@endsection