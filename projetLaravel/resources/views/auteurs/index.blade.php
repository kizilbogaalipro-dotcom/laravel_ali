@extends('layouts.app', ['title' => 'Auteurs'])

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="section-label mb-1">Notre collection</p>
            <h1 class="display-serif fw-bold mb-0">Auteurs</h1>
        </div>
        <span class="badge bg-primary rounded-pill px-3 py-2">{{ $auteurs->count() }} auteur(s)</span>
    </div>

    <div class="row g-4">
        @forelse($auteurs as $auteur)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('auteurs.show', $auteur) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                @if($auteur->photo)
                                    <img class="author-avatar-image" src="{{ asset('storage/'.$auteur->photo) }}"
                                         alt="Portrait de {{ $auteur->nom_complet }}" loading="lazy">
                                @else
                                    <span class="author-avatar">{{ mb_strtoupper(mb_substr($auteur->prenom ?: $auteur->nom, 0, 1)) }}</span>
                                @endif
                                <div>
                                    <h2 class="h5 fw-bold text-dark mb-1">{{ $auteur->nom_complet }}</h2>
                                    @if($auteur->nationalite)
                                        <small class="text-muted">{{ $auteur->nationalite }}</small>
                                    @endif
                                </div>
                            </div>
                            @if($auteur->biographie)
                                <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($auteur->biographie, 110) }}</p>
                            @endif
                            <span class="fw-semibold text-primary">
                                {{ $auteur->livres_count }} livre(s)
                                <i class="fas fa-arrow-right ms-1"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Aucun auteur enregistré.</div></div>
        @endforelse
    </div>
</div>
@endsection
