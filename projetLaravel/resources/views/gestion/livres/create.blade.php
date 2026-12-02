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

    <form method="POST" enctype="multipart/form-data" action="{{ route('gestion.livres.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror"
                       value="{{ old('titre') }}" required>
                @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Auteur</label>
                <select name="auteur_id" class="form-select @error('auteur_id') is-invalid @enderror" required>
                    <option value="">Choisir</option>
                    @foreach($auteurs as $auteur)
                        <option value="{{ $auteur->id }}" {{ old('auteur_id') == $auteur->id ? 'selected' : '' }}>
                            {{ $auteur->nom_complet }}
                        </option>
                    @endforeach
                </select>
                @error('auteur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Éditeur</label>
                <select name="editeur_id" class="form-select @error('editeur_id') is-invalid @enderror">
                    <option value="">Choisir un éditeur (facultatif)</option>
                    @foreach($editeurs as $editeur)
                        <option value="{{ $editeur->id }}" {{ old('editeur_id') == $editeur->id ? 'selected' : '' }}>
                            {{ $editeur->nom }}
                        </option>
                    @endforeach
                </select>
                @error('editeur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Catégorie</label>
                <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror" required>
                    <option value="">Choisir</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Année</label>
                <input type="number" name="annee" class="form-control @error('annee') is-invalid @enderror"
                       value="{{ old('annee') }}">
                @error('annee') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Pages</label>
                <input type="number" name="nb_pages" class="form-control @error('nb_pages') is-invalid @enderror"
                       value="{{ old('nb_pages') }}">
                @error('nb_pages') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                       value="{{ old('isbn') }}">
                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="couverture" class="form-label">Image de couverture</label>
                <input id="couverture" type="file" name="couverture" accept="image/*"
                       class="form-control @error('couverture') is-invalid @enderror">
                <div class="form-text">JPG, PNG ou WebP, 5 Mo maximum.</div>
                @error('couverture') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Résumé</label>
                <textarea name="resume" class="form-control @error('resume') is-invalid @enderror" rows="4">{{ old('resume') }}</textarea>
                @error('resume') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="disponible" value="1"
                           {{ old('disponible', true) ? 'checked' : '' }}>
                    <label class="form-check-label">Disponible</label>
                </div>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="nouveaute" value="1"
                           {{ old('nouveaute') ? 'checked' : '' }}>
                    <label class="form-check-label">Mettre en avant dans les nouveautés</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </form>
</div>
@endsection
