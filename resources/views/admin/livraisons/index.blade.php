@extends('layouts.admin')

@section('content')
    <h1>Livraisons</h1>

    <table style="width:100%; text-align:left">
        <tr><th>N°</th><th>Client</th><th>Adresse</th><th>Statut</th><th>Action</th></tr>
        @forelse($livraisons as $livraison)
            <tr>
                <td>{{ $livraison->id }}</td>
                <td>{{ $livraison->vente->client?->name ?? 'Compte supprimé' }}</td>
                <td>{{ $livraison->adresse }}</td>
                <td>{{ \App\Models\Livraison::STATUTS[$livraison->statut] }}</td>
                <td>
                   @if($livraison->vente->statut !== 'validee')
                    <small>Commande non validée</small>
                    @elseif($suivant = $livraison->suivant())
                        <form method="POST" action="{{ route('admin.livraisons.avancer', $livraison) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="statut" value="{{ $suivant }}">
                            <button type="submit">Passer à : {{ \App\Models\Livraison::STATUTS[$suivant] }}</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Aucune livraison.</td></tr>
        @endforelse
    </table>

    @if($livraisons->previousPageUrl()) <a href="{{ $livraisons->previousPageUrl() }}">Précédent</a> @endif
    @if($livraisons->nextPageUrl()) <a href="{{ $livraisons->nextPageUrl() }}">Suivant</a> @endif
@endsection