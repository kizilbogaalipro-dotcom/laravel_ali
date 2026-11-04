@extends('layouts.app', ['title' => 'Gestion des livres'])

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des livres</h1>
        <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary">Ajouter un livre</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('gestion.livres.index') }}" class="row g-2">
                <div class="col-md-6">
                    <label class="form-label">Filtrer par catégorie</label>
                    <select name="categorie" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ request('categorie') == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-outline-primary" type="submit">Filtrer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Disponibilité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($livres as $livre)
                    <tr>
                        <td>{{ $livre->titre }}</td>
                        <td>{{ $livre->auteur?->nom_complet ?? '—' }}</td>
                        <td>{{ $livre->categorie?->nom ?? '—' }}</td>
                        <td>
                            @if($livre->disponible)
                                <span class="badge bg-success">Disponible</span>
                            @else
                                <span class="badge bg-warning text-dark">Emprunté</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('gestion.livres.show', $livre) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                                <a href="{{ route('gestion.livres.edit', $livre) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form method="POST" action="{{ route('gestion.livres.destroy', $livre) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $livres->links() }}
</div>
@endsection
