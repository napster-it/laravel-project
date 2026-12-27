
@extends('admin.layouts.app')

@section('title', 'Gestion des catégories')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Gestion des catégories</h2>
        <p class="text-muted">Gérer les catégories des médicaments.</p>
    </div>

    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        + Ajouter une catégorie
    </a>

    <a href="{{ route('admin.medicaments.index') }}" class="btn btn-primary">
        retour 
    </a>
</div>

@if($categories->count() > 0)

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nom de la catégorie</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($categories as $categorie)
                        <tr>
                            <td>{{ $categorie->id }}</td>
                            <td>{{ $categorie->nom }}</td>
                            <td>{{ $categorie->created_at->format('d/m/Y') }}</td>

                            <td>
                                <a href="{{ route('admin.categories.edit', $categorie->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Modifier
                                </a>

                                <form action="{{ route('admin.categories.destroy', $categorie->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $categories->links() }}

        </div>
    </div>

@else

    <div class="alert alert-info">
        Aucune catégorie disponible pour le moment.
    </div>

@endif

@endsection
