@extends('layouts.app', ['title' => 'Ajouter un éditeur'])

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <p class="section-label mb-1">Gestion des éditeurs</p>
        <h1 class="display-serif fw-bold mb-0">Ajouter un éditeur</h1>
    </div>

    @include('gestion.editeurs._formulaire')
</div>
@endsection
