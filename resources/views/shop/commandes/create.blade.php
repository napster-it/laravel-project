@extends('layouts.app')

@section('title', 'Ma commande - E-pharma')

@section('content')
    <h1>Valider ma commande</h1>

    <form method="POST" action="{{ route('commandes.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="commande">
            <div>
                <section class="carte">
                    <h2>Livraison</h2>
                    <label for="adresse">Adresse de livraison</label>
                    <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}" required maxlength="255">
                    <p>Paiement à la livraison.</p>
                </section>

                @if ($ordonnanceRequise)
                    <section class="carte">
                        <h2>Ordonnance</h2>
                        <label for="ordonnance">Photo (JPG ou PNG, 2 Mo maximum)</label>
                        <input type="file" id="ordonnance" name="ordonnance" accept="image/jpeg,image/png" required>
                    </section>
                @endif
            </div>

            <aside class="carte">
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
