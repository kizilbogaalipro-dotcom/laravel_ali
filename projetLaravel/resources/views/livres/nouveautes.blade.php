@extends('layouts.app', [
    'title' => 'Nouveautés',
    'breadcrumbs' => [['label' => 'Nouveautés', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <p class="section-label mb-1">À découvrir</p>
        <h1 class="display-serif fw-bold mb-1">Les nouveautés</h1>
        <p class="text-muted mb-0">Les ouvrages mis en avant par la médiathèque, classés par année de publication.</p>
    </div>

    <div class="row g-4">
        @forelse($livres as $livre)
            <div class="col-md-6 col-lg-4">
                <x-livre-card :livre="$livre" />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Aucun livre n'est marqué comme nouveauté pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
