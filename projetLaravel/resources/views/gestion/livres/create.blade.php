@extends('layouts.app', ['title' => 'Ajouter un livre'])

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Ajouter un livre</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('gestion.livres.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control" value="{{ old('titre') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Auteur</label>
                <select name="auteur_id" class="form-select" required>
                    <option value="">Choisir</option>
                    @foreach($auteurs as $auteur)
                        <option value="{{ $auteur->id }}">{{ $auteur->nom_complet }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Catégorie</label>
                <select name="categorie_id" class="form-select" required>
                    <option value="">Choisir</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Année</label>
                <input type="number" name="annee" class="form-control" value="{{ old('annee') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Pages</label>
                <input type="number" name="nb_pages" class="form-control" value="{{ old('nb_pages') }}">
            </div>
            <div class="col-12">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control" value="{{ old('isbn') }}">
            </div>
            <div class="col-12">
                <label class="form-label">Résumé</label>
                <textarea name="resume" class="form-control" rows="4">{{ old('resume') }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="disponible" value="1" checked>
                    <label class="form-check-label">Disponible</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </form>
</div>
@endsection
