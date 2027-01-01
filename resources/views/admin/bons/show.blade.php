@extends('layouts.admin')

@section('content')
    <h1>Bon de commande n°{{ $bon->id }}</h1>
    <p>Fournisseur : {{ $bon->fournisseur->nom }}</p>
    <p>Statut : {{ $bon->statut === 'recu' ? 'Reçu' : 'En attente' }}</p>

    <form method="POST" action="{{ route('admin.bons.receptionner', $bon) }}">
        @csrf
        @method('PATCH')

        <table style="width:100%; text-align:left">
            <tr><th>Médicament</th><th>Quantité</th><th>Numéro de lot</th><th>Péremption</th></tr>
            @foreach($bon->lignes as $ligne)
                <tr>
                    <td>{{ $ligne->medicament->nom }} {{ $ligne->medicament->dosage }}</td>
                    <td>{{ $ligne->quantite }}</td>
                    @if($bon->statut === 'en_attente')
                        <td><input name="lignes[{{ $ligne->id }}][numero_lot]" value="{{ old("lignes.{$ligne->id}.numero_lot") }}" required></td>
                        <td><input type="date" name="lignes[{{ $ligne->id }}][date_peremption]" value="{{ old("lignes.{$ligne->id}.date_peremption") }}" required></td>
                    @else
                        <td>{{ $ligne->numero_lot }}</td>
                        <td>{{ $ligne->date_peremption?->format('d/m/Y') }}</td>
                    @endif
                </tr>
            @endforeach
        </table>

        @if($bon->statut === 'en_attente')
            <button type="submit">Réceptionner</button>
        @endif
    </form>
@endsection