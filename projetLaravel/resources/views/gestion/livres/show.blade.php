@extends('layouts.app', ['title' => $livre->titre])

@section('content')
<div class="container py-4">
    <h1>{{ $livre->titre }}</h1>
    <p><strong>Auteur :</strong> {{ $livre->auteur?->nom_complet ?? '—' }}</p>
    <p><strong>Catégorie :</strong> {{ $livre->categorie?->nom ?? '—' }}</p>
    <p><strong>ISBN :</strong> {{ $livre->isbn ?? '—' }}</p>
    <p><strong>Résumé :</strong> {{ $livre->resume ?? '—' }}</p>
</div>
@endsection
