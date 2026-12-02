{{-- Composant « carte livre » : <x-livre-card :livre="$livre" /> --}}
@props(['livre'])

<div class="card h-100 shadow-sm">
    <div class="book-cover" style="--couleur: {{ $livre->categorie->couleur ?? '#6c757d' }}">
        @if($livre->nouveaute)
            <span class="badge book-new-badge">Nouveauté</span>
        @endif
        @if ($livre->couverture)
            <img class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                 src="{{ asset('storage/'.$livre->couverture) }}"
                 alt="Couverture de {{ $livre->titre }}" loading="lazy">
        @else
            <div class="book-title">{{ $livre->titre }}</div>
        @endif
    </div>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold">{{ $livre->titre }}</h5>
        @if ($livre->auteur)
            <a class="card-text text-decoration-none text-muted mb-2" href="{{ route('auteurs.show', $livre->auteur) }}">
                <i class="fas fa-feather-pointed me-1"></i>{{ $livre->auteur->nom_complet }}
            </a>
        @else
            <p class="card-text text-muted">Auteur inconnu</p>
        @endif

        @if($livre->editeur)
            <p class="small text-muted mb-2">
                <i class="fas fa-building me-1"></i>
                <a href="{{ route('editeurs.show', $livre->editeur) }}" class="text-decoration-none text-muted">
                    {{ $livre->editeur->nom }}
                </a>
            </p>
        @endif

        @if ($livre->annee)
            <p class="small text-muted mb-2">Publié en {{ $livre->annee }}</p>
        @endif

        @if ($livre->categorie)
            <span class="badge mb-2" style="background-color: {{ $livre->categorie->couleur }}; width: fit-content;">
                <i class="{{ $livre->categorie->icone }}"></i> {{ $livre->categorie->nom }}
            </span>
        @endif

        <div class="mt-auto d-flex justify-content-between align-items-center">
            <a href="{{ route('livres.show', $livre->id) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-eye"></i> Voir la fiche
            </a>
            @unless ($livre->disponible)
                <span class="badge bg-warning text-dark">Emprunté</span>
            @endunless
        </div>
    </div>
</div>
