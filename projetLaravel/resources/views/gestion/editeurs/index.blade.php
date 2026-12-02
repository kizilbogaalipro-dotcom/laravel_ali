@extends('layouts.app', [
    'title' => 'Gestion des éditeurs',
    'breadcrumbs' => [['label' => 'Gestion des éditeurs', 'url' => null]],
])

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="section-label mb-1">Espace bibliothécaire</p>
            <h1 class="display-serif fw-bold mb-1">Gestion des éditeurs</h1>
            <p class="text-muted mb-0">Maintenez le répertoire des maisons d’édition du catalogue.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('gestion.livres.index') }}" class="btn btn-outline-primary">Gestion des livres</a>
            <a href="{{ route('gestion.auteurs.index') }}" class="btn btn-outline-primary">Gestion des auteurs</a>
            <a href="{{ route('gestion.editeurs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Ajouter un éditeur
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Éditeur</th>
                        <th>Ville / pays</th>
                        <th>Ouvrages</th>
                        <th><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($editeurs as $editeur)
                        <tr>
                            <td>
                                <a href="{{ route('editeurs.show', $editeur) }}" class="fw-semibold text-decoration-none">
                                    {{ $editeur->nom }}
                                </a>
                            </td>
                            <td>{{ collect([$editeur->ville, $editeur->pays])->filter()->implode(', ') ?: '—' }}</td>
                            <td>{{ $editeur->livres_count }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                    <a href="{{ route('gestion.editeurs.edit', $editeur) }}" class="btn btn-sm btn-outline-primary">
                                        Modifier
                                    </a>
                                    <form method="POST" action="{{ route('gestion.editeurs.destroy', $editeur) }}"
                                          onsubmit="return confirm('Supprimer cet éditeur ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                @if($editeur->livres_count > 0) disabled title="Des livres sont encore associés à cet éditeur." @endif>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-5 text-center text-muted">Aucun éditeur enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $editeurs->links() }}</div>
</div>
@endsection
