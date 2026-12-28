@extends('layouts.app')

@section('title', 'Vérification de facture')

@section('content')
    <h1>Facture authentique</h1>
    <p>Facture n°{{ $vente->id }} du {{ $vente->created_at->format('d/m/Y') }}</p>
    <p>Total : {{ number_format($vente->total, 2, ',', ' ') }} DH</p>
    @if($vente->statut === 'annulee')
        <p><strong>Attention : cette vente a été annulée.</strong></p>
    @endif
@endsection