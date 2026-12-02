@extends('layouts.app', ['title' => 'Ajouter un auteur'])

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <p class="section-label mb-1">Gestion des auteurs</p>
        <h1 class="display-serif fw-bold mb-0">Ajouter un auteur</h1>
    </div>

    @include('gestion.auteurs._formulaire')
</div>
@endsection
