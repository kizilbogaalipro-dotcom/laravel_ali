@extends('layouts.app', ['title' => 'Gestion des catégories'])

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des catégories</h1>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('gestion.categories.store') }}">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Couleur</label>
                        <input type="color" name="couleur" class="form-control form-control-color" value="#6B7280">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="list-group">
        @foreach($categories as $categorie)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge rounded-pill me-2" style="background: {{ $categorie->couleur }};">&nbsp;</span>
                    {{ $categorie->nom }}
                </div>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('gestion.categories.update', $categorie) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="nom" value="{{ $categorie->nom }}">
                        <input type="hidden" name="couleur" value="{{ $categorie->couleur }}">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Renommer</button>
                    </form>
                    <form method="POST" action="{{ route('gestion.categories.destroy', $categorie) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
