@if ($vente->ordonnance)
    <p>
        <a href="{{ route('ordonnances.voir', $vente->ordonnance) }}" target="_blank">Voir l'ordonnance</a>
        ({{ str_replace('_', ' ', $vente->ordonnance->statut) }})
    </p>

    @if ($vente->ordonnance->statut === 'en_attente' && $vente->statut === 'en_attente')
        <form method="POST" action="{{ route('admin.ordonnances.accepter', $vente->ordonnance) }}">
            @csrf
            @method('PATCH')
            <button type="submit">Accepter l'ordonnance</button>
        </form>

        <form method="POST" action="{{ route('admin.ordonnances.refuser', $vente->ordonnance) }}">
            @csrf
            @method('PATCH')
            <input type="text" name="motif_refus" placeholder="Motif du refus" required maxlength="255">
            <button type="submit">Refuser</button>
        </form>
    @endif
@endif
