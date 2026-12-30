@extends('layouts.app')

@section('title', 'Ma commande - E-pharma')

@section('content')
    <h1>Valider ma commande</h1>

    <p><strong>Total : {{ number_format($total, 2, ',', ' ') }} DH</strong> (paiement à la livraison)</p>

    <form method="POST" action="{{ route('commandes.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="adresse">Adresse de livraison</label>
        <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}" required maxlength="255">

        @if ($ordonnanceRequise)
            <p>
                <label for="ordonnance">Photo de l'ordonnance (JPG ou PNG, 2 Mo maximum)</label>
                <input type="file" id="ordonnance" name="ordonnance" accept="image/jpeg,image/png" required>
            </p>
        @endif

        <button type="submit">Commander</button>
    </form>

    <a href="{{ route('panier.index') }}">Retour au panier</a>
@endsection
