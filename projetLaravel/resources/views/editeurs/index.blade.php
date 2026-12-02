@extends('layouts.app', [
    'title' => 'Éditeurs',
    'breadcrumbs' => [['label' => 'Éditeurs', 'url' => null]],
])

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <p class="section-label mb-1">Les maisons du livre</p>
        <h1 class="display-serif fw-bold mb-1">Nos éditeurs</h1>
        <p class="text-muted mb-0">Découvrez les maisons qui donnent vie aux ouvrages du catalogue.</p>
    </div>

    <div class="row g-4">
        @forelse($editeurs as $editeur)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('editeurs.show', $editeur) }}" class="text-decoration-none">
                    <article class="card h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <span class="author-avatar mb-3"><i class="fas fa-building"></i></span>
                            <h2 class="h4 fw-bold">{{ $editeur->nom }}</h2>
                            @if($editeur->ville || $editeur->pays)
                                <p class="text-muted mb-3">
                                    <i class="fas fa-location-dot me-1"></i>
                                    {{ collect([$editeur->ville, $editeur->pays])->filter()->implode(', ') }}
                                </p>
                            @endif
                            <span class="mt-auto fw-semibold text-primary">
                                {{ $editeur->livres_count }} ouvrage(s)
                                <i class="fas fa-arrow-right ms-1"></i>
                            </span>
                        </div>
                    </article>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Aucun éditeur n’est encore référencé.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $editeurs->links() }}</div>
</div>
@endsection
