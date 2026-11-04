@extends('layouts.app', ['title' => $auteur->nom_complet])

@section('content')
<div class="container py-4">
    <h1 class="mb-4">{{ $auteur->nom_complet }}</h1>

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
