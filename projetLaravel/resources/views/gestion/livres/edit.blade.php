@extends('layouts.app', ['title' => 'Modifier un livre'])

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Modifier un livre</h1>

    <form method="POST" action="{{ route('gestion.livres.update', $livre) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control" value="{{ old('titre', $livre->titre) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Auteur</label>
                <select name="auteur_id" class="form-select" required>
                    @foreach($auteurs as $auteur)
                        <option value="{{ $auteur->id }}" {{ old('auteur_id', $livre->auteur_id) == $auteur->id ? 'selected' : '' }}>{{ $auteur->nom_complet }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Catégorie</label>
                <select name="categorie_id" class="form-select" required>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ old('categorie_id', $livre->categorie_id) == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Année</label>
                <input type="number" name="annee" class="form-control" value="{{ old('annee', $livre->annee) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Pages</label>
                <input type="number" name="nb_pages" class="form-control" value="{{ old('nb_pages', $livre->nb_pages) }}">
            </div>
            <div class="col-12">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $livre->isbn) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Résumé</label>
                <textarea name="resume" class="form-control" rows="4">{{ old('resume', $livre->resume) }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="disponible" value="1" {{ old('disponible', $livre->disponible) ? 'checked' : '' }}>
                    <label class="form-check-label">Disponible</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </div>
        </div>
    </form>
</div>
@endsection
