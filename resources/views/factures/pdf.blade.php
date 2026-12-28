<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border-bottom: 1px solid #ccc; padding: 8px; text-align: left; }
        .droite { text-align: right; }
    </style>
</head>
<body>
    <h1>E-pharma</h1>
    <h2>Facture n°{{ $vente->id }}</h2>
    <p>Date : {{ $vente->created_at->format('d/m/Y') }}<br>
       Client : {{ $vente->client?->name ?? 'Client au comptoir' }}</p>

    <table>
        <tr><th>Médicament</th><th>Quantité</th><th class="droite">Prix unitaire</th><th class="droite">Total</th></tr>
        @foreach($vente->lignes as $ligne)
            <tr>
                <td>{{ $ligne->medicament->nom }}</td>
                <td>{{ $ligne->quantite }}</td>
                <td class="droite">{{ number_format($ligne->prix_unitaire, 2, ',', ' ') }} DH</td>
                <td class="droite">{{ number_format($ligne->quantite * $ligne->prix_unitaire, 2, ',', ' ') }} DH</td>
            </tr>
        @endforeach
    </table>

    <h3 class="droite">Total : {{ number_format($vente->total, 2, ',', ' ') }} DH</h3>

    <img src="{{ $qr }}" width="110" height="110" alt="QR code">
    <p>Vérification : {{ $url }}</p>
</body>
</html>