@extends('layouts.admin')

@section('content')
    <h1>Journal des activités</h1>

    <table style="width:100%; border-collapse:collapse; text-align:left">
        <tr>
            <th>Date</th><th>Utilisateur</th><th>Action</th><th>Description</th><th>IP</th>
        </tr>
        @forelse($entrees as $entree)
            <tr>
                <td>{{ $entree->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $entree->user?->email ?? 'Compte supprimé' }}</td>
                <td>{{ $entree->action }}</td>
                <td>{{ $entree->description }}</td>
                <td>{{ $entree->ip }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Aucune activité enregistrée.</td></tr>
        @endforelse
    </table>

    <p style="margin-top:20px">
        @if($entrees->previousPageUrl()) <a href="{{ $entrees->previousPageUrl() }}">Précédent</a> @endif
        @if($entrees->nextPageUrl()) <a href="{{ $entrees->nextPageUrl() }}">Suivant</a> @endif
    </p>
@endsection
