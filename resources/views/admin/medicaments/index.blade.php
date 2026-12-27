
@extends('admin.layouts.app')

@section('title', 'Gestion des médicaments')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Gestion des médicaments</h2>
        <p class="text-muted">Gérer les médicaments du catalogue.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            + Ajouter une catégorie
        </a>

        <a href="{{ route('admin.medicaments.create') }}" class="btn btn-primary">
            + Ajouter un médicament
        </a>
    </div>
</div>

<form action="{{ route('admin.medicaments.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Rechercher un médicament..."
            value="{{ request('search') }}"
        >

        <button class="btn btn-outline-primary" type="submit">
            Rechercher
        </button>
    </div>
</form>

@if($medicaments->count() > 0)

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Principe actif</th>
                    <th>Dosage</th>
                    <th>Forme</th>
                    <th>Prix</th>
                    <th>Ordonnance</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($medicaments as $medicament)
                <tr>
                    <td>{{ $medicament->nom }}</td>
                    <td>{{ $medicament->categorie->nom }}</td>
                    <td>{{ $medicament->principe_actif }}</td>
                    <td>{{ $medicament->dosage }}</td>
                    <td>{{ $medicament->forme }}</td>
                    <td>{{ number_format($medicament->prix, 2) }} DH</td>

                    <td>
                        {{ $medicament->ordonnance_requise ? 'Oui' : 'Non' }}
                    </td>

                    <td>
                        <a href="{{ route('admin.medicaments.edit', $medicament->id) }}"
                           class="btn btn-sm btn-warning">
                            Modifier
                        </a>

                        <form action="{{ route('admin.medicaments.destroy', $medicament->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Supprimer ce médicament ?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $medicaments->links() }}
    </div>
</div>

@else
    <div class="alert alert-info">
        Aucun médicament trouvé.
    </div>
@endif

@endsection
