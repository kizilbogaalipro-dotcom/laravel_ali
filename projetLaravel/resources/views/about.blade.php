@extends('layouts.app', [
    'title' => 'À propos',
    'breadcrumbs' => [['label' => 'À propos', 'url' => null]],
])

@section('content')
<div class="container py-2">
    <section class="hero-section text-white p-4 p-md-5 mb-5">
        <div class="row align-items-center position-relative" style="z-index: 1;">
            <div class="col-lg-8">
                <p class="section-label text-white-50 mb-3">La médiathèque BiblioTech</p>
                <h1 class="display-serif display-4 fw-bold mb-3">La lecture ouvre de nouvelles portes.</h1>
                <p class="lead mb-4">
                    Explorez notre catalogue, découvrez des auteurs et trouvez les informations utiles
                    pour choisir votre prochaine lecture.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('livres.index') }}" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-book-open me-2" aria-hidden="true"></i>Explorer le catalogue
                    </a>
                    <a href="{{ route('nouveautes.index') }}" class="btn btn-outline-light btn-lg px-4">
                        Voir les nouveautés
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                <div class="hero-art rounded-circle d-flex align-items-center justify-content-center"
                     role="img" aria-label="Illustration de livres">
                    <i class="fas fa-book-open" aria-hidden="true" style="font-size: 88px;"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5" aria-labelledby="decouvrir-title">
        <div class="mb-4">
            <p class="section-label mb-1">Bienvenue</p>
            <h2 id="decouvrir-title" class="display-serif fw-bold mb-2">Une médiathèque à explorer</h2>
            <p class="text-muted mb-0">
                BiblioTech rassemble les ouvrages et leurs informations dans un espace simple à parcourir.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <article class="card h-100">
                    <div class="card-body p-4">
                        <span class="brand-mark bg-primary text-white mb-3">
                            <i class="fas fa-book" aria-hidden="true"></i>
                        </span>
                        <h3 class="h5 fw-bold">Un catalogue à découvrir</h3>
                        <p class="text-muted mb-0">
                            Parcourez les livres par catégorie et consultez leur résumé, leur disponibilité et leur éditeur.
                        </p>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card h-100">
                    <div class="card-body p-4">
                        <span class="brand-mark bg-primary text-white mb-3">
                            <i class="fas fa-feather-pointed" aria-hidden="true"></i>
                        </span>
                        <h3 class="h5 fw-bold">Des auteurs à rencontrer</h3>
                        <p class="text-muted mb-0">
                            Retrouvez leurs biographies et les ouvrages présents dans la collection.
                        </p>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card h-100">
                    <div class="card-body p-4">
                        <span class="brand-mark bg-primary text-white mb-3">
                            <i class="fas fa-bookmark" aria-hidden="true"></i>
                        </span>
                        <h3 class="h5 fw-bold">Des emprunts faciles à suivre</h3>
                        <p class="text-muted mb-0">
                            Connectez-vous pour emprunter un livre disponible et retrouver vos emprunts en cours.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="card mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="section-label mb-1">Votre prochaine lecture</p>
                    <h2 class="display-serif fw-bold mb-2">Et si vous commenciez maintenant&nbsp;?</h2>
                    <p class="text-muted mb-0">
                        Faites un tour dans le catalogue et laissez-vous guider par les nouveautés et les auteurs.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('livres.index') }}" class="btn btn-primary btn-lg">
                        Découvrir les livres <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
