@extends('layouts.app', [
    'title' => $livre->titre,
    'breadcrumbs' => [
        ['label' => 'Catalogue', 'url' => route('livres.index')],
        ['label' => $livre->titre, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="book-cover" style="height: 360px; --couleur: {{ $livre->categorie->couleur ?? '#6c757d' }}">
                    @if($livre->couverture)
                        <img class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                             src="{{ asset('storage/'.$livre->couverture) }}"
                             alt="Couverture de {{ $livre->titre }}">
                    @else
                        <div class="book-title" style="font-size: 18px;">{{ $livre->titre }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">{{ $livre->titre }}</h1>
                    @if ($livre->disponible)
                        <span class="badge bg-success fs-6">Disponible</span>
                    @else
                        <span class="badge bg-warning text-dark fs-6">Emprunté</span>
                    @endif
                </div>

                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3"><i class="fas fa-user"></i> Auteur</dt>
                        <dd class="col-sm-9">
                            @if ($livre->auteur)
                                <span class="d-inline-flex align-items-center gap-2">
                                    @if($livre->auteur->photo)
                                        <img class="author-avatar-image" src="{{ asset('storage/'.$livre->auteur->photo) }}"
                                             alt="Portrait de {{ $livre->auteur->nom_complet }}" loading="lazy">
                                    @endif
                                    <a href="{{ route('auteurs.show', $livre->auteur) }}" class="text-decoration-none fw-semibold">
                                        {{ $livre->auteur->nom_complet }}
                                    </a>
                                </span>
                            @else
                                Inconnu
                            @endif
                        </dd>

                        <dt class="col-sm-3"><i class="fas fa-tag"></i> Catégorie</dt>
                        <dd class="col-sm-9">{{ $livre->categorie->nom ?? 'Non classé' }}</dd>

                        <dt class="col-sm-3"><i class="fas fa-calendar"></i> Année</dt>
                        <dd class="col-sm-9">{{ $livre->annee }}</dd>

                        <dt class="col-sm-3"><i class="fas fa-file-alt"></i> Pages</dt>
                        <dd class="col-sm-9">{{ $livre->nb_pages }}</dd>

                        <dt class="col-sm-3"><i class="fas fa-barcode"></i> ISBN</dt>
                        <dd class="col-sm-9"><code>{{ $livre->isbn }}</code></dd>
                    </dl>

                    <h2 class="h5">Résumé</h2>
                    <p>{{ $livre->resume }}</p>
                </div>
            </div>
        </div>
    </div>

    @if ($livre->disponible)
        <div class="mt-4">
            @auth
                <form method="POST" action="{{ route('livres.emprunter', $livre) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Emprunter</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Connectez-vous pour emprunter</a>
            @endauth
        </div>
    @endif

    @if ($livresAssocies->isNotEmpty())
        <h2 class="h4 mt-5">Dans la même catégorie</h2>
        <div class="row">
            @foreach ($livresAssocies as $autre)
                <div class="col-md-4 mb-3"><x-livre-card :livre="$autre" /></div>
            @endforeach
        </div>
    @endif
</div>
@endsection
