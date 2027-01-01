@extends('layouts.app')

@section('title', $medicament->nom . ' - E-pharma')

@section('content')
    <p><a href="{{ route('boutique.index') }}">Retour à la boutique</a></p>

    <h1>{{ $medicament->nom }}</h1>
    @if ($medicament->image)
    <img src="{{ asset('storage/' . $medicament->image) }}" alt="{{ $medicament->nom }}" style="max-width:300px">
@endif

    <div class="commande">
        <section class="carte">
            <div class="image-neutre">Pas de photo</div>

            <p>Catégorie : {{ $medicament->categorie->nom }}</p>
            <p>Principe actif : {{ $medicament->principe_actif }}</p>
            <p>Dosage : {{ $medicament->dosage }}</p>
            <p>Forme : {{ $medicament->forme }}</p>
        </section>

        <aside class="carte">
            <p class="prix"><strong>{{ number_format($medicament->prix, 2, ',', ' ') }} DH</strong></p>

            @if ($medicament->ordonnance_requise)
                <p><span class="badge">Ordonnance requise</span></p>
                <p>Une ordonnance est nécessaire pour ce médicament.</p>
            @endif

            <form method="POST" action="{{ route('panier.store', $medicament) }}">
                @csrf
                <label for="quantite">Quantité</label>
                <input type="number" id="quantite" name="quantite" value="1" min="1" max="100">
                <button type="submit">Ajouter au panier</button>
            </form>
        </aside>
    </div>

    <h2>Médicaments équivalents</h2>
    <ul>
        @forelse ($medicament->equivalents() as $equivalent)
            <li>
                <a href="{{ route('boutique.show', $equivalent) }}">{{ $equivalent->nom }}</a>
                : {{ number_format($equivalent->prix, 2, ',', ' ') }} DH
            </li>
        @empty
            <li>Aucun équivalent disponible.</li>
        @endforelse
    </ul>
@endsection
