@extends('layouts.app', ['title' => 'Accueil'])

@section('content')
<div class="container py-2">
    <div class="hero-section text-white p-4 p-md-5 mb-5">
        <div class="row align-items-center position-relative" style="z-index: 1;">
            <div class="col-lg-7">
                <p class="section-label text-white-50 mb-3">Médiathèque de la communauté</p>
                <h1 class="display-serif display-4 fw-bold mb-3">Le plaisir de lire,<br>tout près de chez vous.</h1>
                <p class="lead text-white-75 mb-4">Explorez nos auteurs, découvrez nos catégories et trouvez votre prochaine lecture.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('livres.index') }}" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-book-open me-2"></i>Explorer le catalogue
                    </a>
                    <a href="{{ route('auteurs.index') }}" class="btn btn-outline-light btn-lg px-4">
                        Tous les auteurs
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-end">
                <div class="hero-art rounded-circle d-flex align-items-center justify-content-center">
                    <i class="fas fa-book-open" style="font-size: 92px;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100"><div class="card-body text-center">
                <i class="fas fa-book fa-lg text-primary mb-2"></i>
                <h2 class="fw-bold mb-0">{{ $stats['totalLivres'] }}</h2>
                <small class="text-muted">Livres</small>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100"><div class="card-body text-center">
                <i class="fas fa-check-circle fa-lg text-success mb-2"></i>
                <h2 class="fw-bold mb-0">{{ $stats['livresDisponibles'] }}</h2>
                <small class="text-muted">Disponibles</small>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100"><div class="card-body text-center">
                <i class="fas fa-tags fa-lg text-primary mb-2"></i>
                <h2 class="fw-bold mb-0">{{ $stats['totalCategories'] }}</h2>
                <small class="text-muted">Catégories</small>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100"><div class="card-body text-center">
                <i class="fas fa-user-pen fa-lg mb-2" style="color:#b86b30;"></i>
                <h2 class="fw-bold mb-0">{{ $stats['totalAuteurs'] }}</h2>
                <small class="text-muted">Auteurs</small>
            </div></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="section-label mb-1">À découvrir</p>
            <h2 class="display-serif fw-bold mb-0">Nouveautés</h2>
        </div>
        <a href="{{ route('nouveautes.index') }}" class="text-decoration-none fw-bold">Toutes les nouveautés <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4 mb-5">
        @forelse($livresEnVedette as $livre)
            <div class="col-md-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Le catalogue est vide. Lancez <code>php artisan migrate:fresh --seed</code> pour le remplir.
                </div>
            </div>
        @endforelse
    </div>

    <div class="row g-5 mb-4">
        <div class="col-lg-7">
            <p class="section-label mb-1">Explorer</p>
            <h2 class="display-serif fw-bold mb-4">Les catégories</h2>
            <div class="row g-3">
                @foreach($categories as $categorie)
                    <div class="col-md-6">
                        <a href="{{ route('categories.show', $categorie->slug) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                                          style="width:52px;height:52px;background:{{ $categorie->couleur }}20;color:{{ $categorie->couleur }};">
                                        <i class="{{ $categorie->icone ?: 'fas fa-book' }}"></i>
                                    </span>
                                    <div>
                                        <h3 class="h6 fw-bold text-dark mb-1">{{ $categorie->nom }}</h3>
                                        <small class="text-muted">{{ $categorie->livres_count }} livre(s)</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-5">
            <p class="section-label mb-1">Rencontrez</p>
            <h2 class="display-serif fw-bold mb-4">Nos auteurs</h2>
            <div class="d-grid gap-3">
                @foreach($auteurs as $auteur)
                    <a href="{{ route('auteurs.show', $auteur) }}" class="text-decoration-none">
                        <div class="card shadow-sm">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="author-avatar">{{ mb_strtoupper(mb_substr($auteur->prenom ?: $auteur->nom, 0, 1)) }}</span>
                                <div>
                                    <h3 class="h6 fw-bold text-dark mb-1">{{ $auteur->nom_complet }}</h3>
                                    <small class="text-muted">{{ $auteur->livres_count }} livre(s) au catalogue</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted ms-auto"></i>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
