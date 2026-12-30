    @extends('layouts.admin')

@section('content')
    <h1>Commandes en ligne</h1>

    <div style="overflow-x:auto">
    <table style="width:100%; text-align:left">
        <tr><th>N°</th><th>Client</th><th>Produits et lots</th><th>Total</th><th>Statut</th><th>Actions</th></tr>
        @forelse($ventes as $vente)
            <tr>
                <td>{{ $vente->id }}</td>
                <td>{{ $vente->client?->name ?? 'Compte supprimé' }}</td>
                <td>
                    @foreach($vente->lignes as $ligne)
                        <div>
                            {{ $ligne->quantite }} × {{ $ligne->medicament->nom }}
                            @if($ligne->medicament->ordonnance_requise) <strong>(ordonnance)</strong> @endif
                            @foreach($ligne->allocations as $allocation)
                                <br><small>Lot {{ $allocation->lot->numero }} : {{ $allocation->quantite }}</small>
                            @endforeach
                        </div>
                    @endforeach
                </td>
                <td>{{ $vente->total }} DH</td>
                <td>{{ ['en_attente' => 'En attente', 'validee' => 'Validée', 'annulee' => 'Annulée'][$vente->statut] ?? $vente->statut }}</td>
                <td>
                    @include('admin.ordonnances.bloc')
                    @if($vente->statut === 'en_attente')
                        <form method="POST" action="{{ route('admin.commandes.valider', $vente) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Valider</button>
                        </form>
                    @endif
                    @if($vente->statut !== 'annulee' && (! $vente->livraison || $vente->livraison->statut === 'en_attente'))
                        <form method="POST" action="{{ route('admin.commandes.annuler', $vente) }}"
                              onsubmit="return confirm('Annuler cette commande ?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Annuler</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Aucune commande.</td></tr>
        @endforelse
    </table>
    </div>

    @if($ventes->previousPageUrl()) <a href="{{ $ventes->previousPageUrl() }}">Précédent</a> @endif
    @if($ventes->nextPageUrl()) <a href="{{ $ventes->nextPageUrl() }}">Suivant</a> @endif
@endsection
