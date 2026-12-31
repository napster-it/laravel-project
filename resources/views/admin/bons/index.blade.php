@extends('layouts.admin')

@section('content')
    <h1>Bons de commande</h1>
    <p><a href="{{ route('admin.bons.create') }}">Nouveau bon</a></p>

    <table style="width:100%; text-align:left">
        <tr><th>N°</th><th>Fournisseur</th><th>Date</th><th>Statut</th></tr>
        @forelse($bons as $bon)
            <tr>
                <td><a href="{{ route('admin.bons.show', $bon) }}">{{ $bon->id }}</a></td>
                <td>{{ $bon->fournisseur->nom }}</td>
                <td>{{ $bon->created_at->format('d/m/Y') }}</td>
                <td>{{ $bon->statut === 'recu' ? 'Reçu' : 'En attente' }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Aucun bon de commande.</td></tr>
        @endforelse
    </table>
@endsection