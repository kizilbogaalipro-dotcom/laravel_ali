@extends('layouts.app', ['title' => 'Modifier un livre'])

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Modifier un livre</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ route('gestion.livres.update', $livre) }}">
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
                <label class="form-label">Éditeur</label>
                <select name="editeur_id" class="form-select @error('editeur_id') is-invalid @enderror">
                    <option value="">Sans éditeur renseigné</option>
                    @foreach($editeurs as $editeur)
                        <option value="{{ $editeur->id }}" {{ old('editeur_id', $livre->editeur_id) == $editeur->id ? 'selected' : '' }}>
                            {{ $editeur->nom }}
                        </option>
                    @endforeach
                </select>
                @error('editeur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                <label for="couverture" class="form-label">Image de couverture</label>
                @if($livre->couverture)
                    <div class="mb-2">
                        <img class="book-cover-preview" src="{{ asset('storage/'.$livre->couverture) }}"
                             alt="Couverture actuelle de {{ $livre->titre }}">
                    </div>
                @endif
                <input id="couverture" type="file" name="couverture" accept="image/*"
                       class="form-control @error('couverture') is-invalid @enderror">
                <div class="form-text">JPG, PNG ou WebP, 5 Mo maximum. Laissez vide pour conserver la couverture actuelle.</div>
                @error('couverture') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="nouveaute" value="1"
                           {{ old('nouveaute', $livre->nouveaute) ? 'checked' : '' }}>
                    <label class="form-check-label">Mettre en avant dans les nouveautés</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </div>
        </div>
    </form>
</div>
@endsection
