@extends('layouts.app', [
    'title' => $editeur->nom,
    'breadcrumbs' => [
        ['label' => 'Éditeurs', 'url' => route('editeurs.index')],
        ['label' => $editeur->nom, 'url' => null],
    ],
])

@section('content')
<div class="container py-4">
    <section class="card mb-5">
        <div class="card-body p-4 p-md-5">
            <span class="author-avatar mb-3"><i class="fas fa-building"></i></span>
            <p class="section-label mb-1">Maison d’édition</p>
            <h1 class="display-serif fw-bold mb-3">{{ $editeur->nom }}</h1>
            @if($editeur->ville || $editeur->pays)
                <p class="text-muted">
                    <i class="fas fa-location-dot me-2"></i>
                    {{ collect([$editeur->ville, $editeur->pays])->filter()->implode(', ') }}
                </p>
            @endif
            @if($editeur->description)
                <p class="mb-3">{{ $editeur->description }}</p>
            @endif
            @if($editeur->site_web)
                <a href="{{ $editeur->site_web }}" target="_blank" rel="noopener noreferrer"
                   class="btn btn-outline-primary">
                    Visiter le site <i class="fas fa-arrow-up-right-from-square ms-1"></i>
                </a>
            @endif
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="section-label mb-1">Au catalogue</p>
            <h2 class="display-serif fw-bold mb-0">Ses ouvrages</h2>
        </div>
        <span class="badge rounded-pill bg-primary">{{ $livres->total() }} livre(s)</span>
    </div>

    <div class="row g-4">
        @forelse($livres as $livre)
            <div class="col-md-6 col-lg-4">
                <x-livre-card :livre="$livre" />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Aucun ouvrage n’est encore associé à cet éditeur.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $livres->links() }}</div>
</div>
@endsection
