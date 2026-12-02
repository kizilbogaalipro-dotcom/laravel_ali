@extends('layouts.app', ['title' => $auteur->nom_complet])

@section('content')
<div class="container py-4">
    <div class="card shadow-sm mb-5">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
                @if($auteur->photo)
                    <img class="author-avatar-image flex-shrink-0" style="width:88px;height:88px;"
                         src="{{ asset('storage/'.$auteur->photo) }}"
                         alt="Portrait de {{ $auteur->nom_complet }}">
                @else
                    <span class="author-avatar flex-shrink-0" style="width:88px;height:88px;font-size:2rem;">
                        {{ mb_strtoupper(mb_substr($auteur->prenom ?: $auteur->nom, 0, 1)) }}
                    </span>
                @endif
                <div>
                    <p class="section-label mb-1">Auteur</p>
                    <h1 class="display-serif fw-bold mb-2">{{ $auteur->nom_complet }}</h1>
                    @if($auteur->nationalite)
                        <p class="text-muted mb-2"><i class="fas fa-earth-europe me-2"></i>{{ $auteur->nationalite }}</p>
                    @endif
                    @if($auteur->biographie)
                        <p class="mb-0">{{ $auteur->biographie }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($livres->isEmpty())
        <div class="alert alert-info">Aucun livre pour cet auteur.</div>
    @else
        <div class="row g-4">
            @foreach($livres as $livre)
                <div class="col-md-4">
                    <x-livre-card :livre="$livre" />
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
