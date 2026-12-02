<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' : '' }}BiblioTech</title>

    {{-- Bootstrap 5 et Font Awesome depuis un CDN : pas de compilation front (npm) nécessaire --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/bibliotech.css') }}?v={{ filemtime(public_path('css/bibliotech.css')) }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-xxl navbar-dark site-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-mark"><i class="fas fa-book-open"></i></span>
                <span>BiblioTech</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('livres.*') ? 'active' : '' }}" href="{{ route('livres.index') }}">
                            <i class="fas fa-book"></i> Catalogue
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nouveautes.*') ? 'active' : '' }}" href="{{ route('nouveautes.index') }}">
                            <span class="novelty-mark" aria-hidden="true"><i class="fas fa-star"></i></span>
                            Nouveautés
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('emprunts.mes') ? 'active' : '' }}"
                               href="{{ route('emprunts.mes') }}">
                                <i class="fas fa-bookmark"></i> Mes emprunts
                            </a>
                        </li>
                    @endauth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                            <i class="fas fa-tags"></i> Catégories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('auteurs.*') ? 'active' : '' }}" href="{{ route('auteurs.index') }}">
                            <i class="fas fa-user-pen"></i> Auteurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('editeurs.*') ? 'active' : '' }}" href="{{ route('editeurs.index') }}">
                            <i class="fas fa-building"></i> Éditeurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="fas fa-info-circle"></i> À propos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->isBibliothecaire())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('gestion.*') ? 'active' : '' }}"
                                   href="{{ route('gestion.livres.index') }}">
                                    <i class="fas fa-sliders"></i> Gestion
                                </a>
                            </li>

                        @endif
                    @endauth
                </ul>

                @auth
                    <div class="d-flex align-items-center gap-2 me-3 text-white-50">
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                    </form>
                @else
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Connexion</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">S'inscrire</a>
                    </div>
                @endauth

                <form class="d-flex site-search" action="{{ route('livres.search') }}" method="GET" role="search">
                    <input class="form-control me-2" type="search" name="q" aria-label="Rechercher"
                           placeholder="Titre ou auteur…" value="{{ request('q') }}">
                    <button class="btn btn-outline-light" type="submit" aria-label="Lancer la recherche">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    @if(isset($breadcrumbs) && count($breadcrumbs) > 0)
    <nav aria-label="Fil d'Ariane" class="bg-white shadow-sm">
        <div class="container">
            <ol class="breadcrumb py-3 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                @foreach($breadcrumbs as $breadcrumb)
                    @if($loop->last || empty($breadcrumb['url']))
                        <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb['label'] }}</li>
                    @else
                        <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a></li>
                    @endif
                @endforeach
            </ol>
        </div>
    </nav>
    @endif

    <main class="py-4">
        {{-- Messages « flash » : déposés en session par un contrôleur, affichés une seule fois --}}
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="site-footer text-light mt-5">
        <div class="container py-4 d-flex flex-wrap justify-content-between gap-2">
            <span><i class="fas fa-book-open me-2"></i>BiblioTech — médiathèque (projet pédagogique BTS SIO SLAM)</span>
            <small>Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
