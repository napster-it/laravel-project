@extends('layouts.app')

@section('title', 'Ma commande - E-pharma')

@section('content')
    <style>
        .paiement { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start; }
        .bloc { border: 1px solid #ddd; border-radius: 8px; padding: 16px; background: white; margin-bottom: 16px; }
        .bloc input[type=text] { width: 100%; }
        .bloc button { width: 100%; }
        @media (max-width: 700px) { .paiement { grid-template-columns: 1fr; } }
    </style>

    <h1>Valider ma commande</h1>

    <form method="POST" action="{{ route('commandes.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="paiement">
            <div>
                <section class="bloc">
                    <h2>Livraison</h2>
                    <label for="adresse">Adresse de livraison</label>
                    <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}" required maxlength="255">
                    <p>Paiement à la livraison.</p>
                </section>

                @if ($ordonnanceRequise)
                    <section class="bloc">
                        <h2>Ordonnance</h2>
                        <label for="ordonnance">Photo (JPG ou PNG, 2 Mo maximum)</label>
                        <input type="file" id="ordonnance" name="ordonnance" accept="image/jpeg,image/png" required>
                    </section>
                @endif
            </div>

            <aside class="bloc">
                <h2>Résumé</h2>

                @foreach ($lignes as $ligne)
                    <p>
                        {{ $ligne['quantite'] }} x {{ $ligne['medicament']->nom }} :
                        {{ number_format($ligne['sous_total'], 2, ',', ' ') }} DH
                    </p>
                @endforeach

                <h3>Total : {{ number_format($total, 2, ',', ' ') }} DH</h3>

                <button type="submit">Commander</button>
                <p><a href="{{ route('panier.index') }}">Retour au panier</a></p>
            </aside>
        </div>
    </form>
@endsection
