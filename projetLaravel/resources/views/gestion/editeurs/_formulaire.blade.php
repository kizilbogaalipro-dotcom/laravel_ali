<div class="card">
    <div class="card-body p-4">
        <form method="POST" action="{{ $editeur->exists ? route('gestion.editeurs.update', $editeur) : route('gestion.editeurs.store') }}">
            @csrf
            @if($editeur->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-12">
                    <label for="nom" class="form-label">Nom de l’éditeur <span class="text-danger">*</span></label>
                    <input id="nom" name="nom" value="{{ old('nom', $editeur->nom) }}"
                           class="form-control @error('nom') is-invalid @enderror" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="ville" class="form-label">Ville</label>
                    <input id="ville" name="ville" value="{{ old('ville', $editeur->ville) }}"
                           class="form-control @error('ville') is-invalid @enderror">
                    @error('ville') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="pays" class="form-label">Pays</label>
                    <input id="pays" name="pays" value="{{ old('pays', $editeur->pays) }}"
                           class="form-control @error('pays') is-invalid @enderror">
                    @error('pays') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="site_web" class="form-label">Site web</label>
                    <input id="site_web" type="url" name="site_web" value="{{ old('site_web', $editeur->site_web) }}"
                           placeholder="https://exemple.fr"
                           class="form-control @error('site_web') is-invalid @enderror">
                    @error('site_web') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Présentation</label>
                    <textarea id="description" name="description" rows="5"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $editeur->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        {{ $editeur->exists ? 'Enregistrer les modifications' : 'Créer l’éditeur' }}
                    </button>
                    <a href="{{ route('gestion.editeurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
