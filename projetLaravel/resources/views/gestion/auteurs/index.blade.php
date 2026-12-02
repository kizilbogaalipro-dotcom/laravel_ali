@extends('layouts.app', [
    'title' => 'Gestion des auteurs',
    'breadcrumbs' => [
        ['label' => 'Gestion des auteurs', 'url' => null],
    ],
])

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="section-label mb-1">Espace bibliothécaire</p>
            <h1 class="display-serif fw-bold mb-1">Gestion des auteurs</h1>
            <p class="text-muted mb-0">Consultez et mettez à jour les informations des auteurs.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('gestion.livres.index') }}" class="btn btn-outline-primary">Gestion des livres</a>
            <a href="{{ route('gestion.editeurs.index') }}" class="btn btn-outline-primary">Gestion des éditeurs</a>
            <a href="{{ route('gestion.auteurs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Ajouter un auteur
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Nationalité</th>
                        <th>Date de naissance</th>
                        <th>Ouvrages</th>
                        <th><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auteurs as $auteur)
                        <tr>
                            <td>
                                <span class="d-inline-flex align-items-center gap-2">
                                    @if($auteur->photo)
                                        <img class="author-avatar-image author-avatar-image-sm"
                                             src="{{ asset('storage/'.$auteur->photo) }}"
                                             alt="" loading="lazy">
                                    @endif
                                    <a href="{{ route('auteurs.show', $auteur) }}" class="fw-semibold text-decoration-none">
                                        {{ $auteur->nom_complet }}
                                    </a>
                                </span>
                            </td>
                            <td>{{ $auteur->nationalite }}</td>
                            <td>{{ $auteur->date_naissance?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $auteur->livres_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('gestion.auteurs.edit', $auteur) }}" class="btn btn-sm btn-outline-primary">
                                    Modifier
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center text-muted">Aucun auteur enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $auteurs->links() }}</div>
</div>
@endsection
