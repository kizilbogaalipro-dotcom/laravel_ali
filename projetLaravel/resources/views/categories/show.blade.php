@extends('layouts.app', ['title' => $categorie->nom])

@section('content')
<div class="container py-4">
    <h1 class="mb-4">{{ $categorie->nom }}</h1>

    @if($livres->isEmpty())
        <div class="alert alert-info">Aucun livre dans cette catégorie.</div>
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
