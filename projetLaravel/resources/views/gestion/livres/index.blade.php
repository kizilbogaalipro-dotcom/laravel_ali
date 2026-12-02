@extends('layouts.app', ['title' => 'Gestion des livres'])

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="section-label mb-1">Espace bibliothécaire</p>
            <h1 class="display-serif fw-bold mb-0">Gestion des livres</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('gestion.auteurs.index') }}" class="btn btn-outline-primary">Gérer les auteurs</a>
            <a href="{{ route('gestion.editeurs.index') }}" class="btn btn-outline-primary">Gérer les éditeurs</a>
            <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary">Ajouter un livre</a>
        </div>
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
                    <th>Éditeur</th>
                    <th>Catégorie</th>
                    <th>Disponibilité</th>
                    <th>Nouveauté</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($livres as $livre)
                    <tr>
                        <td>
                            <span class="d-inline-flex align-items-center gap-2">
                                @if($livre->couverture)
                                    <img class="book-cover-thumbnail" src="{{ asset('storage/'.$livre->couverture) }}"
                                         alt="" loading="lazy">
                                @endif
                                <a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a>
                            </span>
                        </td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-2">
                                @if($livre->auteur?->photo)
                                    <img class="author-avatar-image author-avatar-image-sm"
                                         src="{{ asset('storage/'.$livre->auteur->photo) }}"
                                         alt="" loading="lazy">
                                @endif
                                {{ $livre->auteur?->nom_complet ?? '—' }}
                            </span>
                        </td>
                        <td>{{ $livre->editeur?->nom ?? '—' }}</td>
                        <td>{{ $livre->categorie?->nom ?? '—' }}</td>
                        <td>
                            @if($livre->disponible)
                                <span class="badge bg-success">Disponible</span>
                            @else
                                <span class="badge bg-warning text-dark">Emprunté</span>
                            @endif
                        </td>
                        <td>
                            @if($livre->nouveaute)
                                <span class="badge text-bg-warning">En vitrine</span>
                            @else
                                <span class="text-muted">—</span>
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
