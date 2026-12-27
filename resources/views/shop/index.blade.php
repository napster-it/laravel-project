@extends('layouts.app')

@section('title', 'Boutique - E-pharma')

@section('content')
    <h1>Boutique</h1>

    <form method="GET" action="{{ route('boutique.index') }}">
        <input type="text" name="q" value="{{ $recherche }}" placeholder="Nom ou principe actif">

        <select name="categorie">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected($categorieId === $categorie->id)>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>

        <button type="submit">Rechercher</button>
    </form>

    @forelse ($medicaments as $medicament)
        <article>
            <h3>
                <a href="{{ route('boutique.show', $medicament) }}">{{ $medicament->nom }}</a>
            </h3>
            <p>{{ $medicament->categorie->nom }} - {{ $medicament->dosage }} - {{ $medicament->forme }}</p>
            <strong>{{ number_format($medicament->prix, 2, ',', ' ') }} DH</strong>

            @if ($medicament->ordonnance_requise)
                <p>Ordonnance requise</p>
            @endif
        </article>
    @empty
        <p>Aucun médicament trouvé.</p>
    @endforelse

    {{ $medicaments->links() }}
@endsection
