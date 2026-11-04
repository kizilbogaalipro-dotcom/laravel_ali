@extends('layouts.app', ['title' => 'Catégories'])

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Catégories</h1>

    <div class="row g-4">
        @foreach($categories as $categorie)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="badge rounded-pill" style="background: {{ $categorie->couleur }}; width: 18px; height: 18px; display:inline-block;"></span>
                            <h2 class="h5 mb-0"><a href="{{ route('categories.show', $categorie->slug) }}" class="text-decoration-none">{{ $categorie->nom }}</a></h2>
                        </div>
                        <p class="text-muted mb-2">{{ $categorie->description }}</p>
                        <small>{{ $categorie->livres_count }} livre(s)</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
