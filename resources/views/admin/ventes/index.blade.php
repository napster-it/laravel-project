@extends('layouts.admin')

@section('title', 'Ventes - E-pharma')

@section('content')
    <h1>Ventes</h1>

    @forelse ($ventes as $vente)
        <article>
            <h3>Vente n°{{ $vente->id }} : {{ $vente->client?->name ?? 'Comptoir' }}</h3>
            <p>
                {{ number_format($vente->total, 2, ',', ' ') }} DH -
                Statut : {{ str_replace('_', ' ', $vente->statut) }}
            </p>

            <ul>
                @foreach ($vente->lignes as $ligne)
                    <li>{{ $ligne->quantite }} x {{ $ligne->medicament->nom }}</li>
                @endforeach
            </ul>

            @if ($vente->statut === 'en_attente')
                <form method="POST" action="{{ route('admin.ventes.valider', $vente) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Valider</button>
                </form>
            @endif

            @if ($vente->statut !== 'annulee')
                <form method="POST" action="{{ route('admin.ventes.annuler', $vente) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Annuler</button>
                </form>
            @endif
        </article>
    @empty
        <p>Aucune vente.</p>
    @endforelse

    {{ $ventes->links() }}
@endsection
