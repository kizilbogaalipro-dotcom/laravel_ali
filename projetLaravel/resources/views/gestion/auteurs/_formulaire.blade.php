<div class="card">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data" action="{{ $auteur->exists ? route('gestion.auteurs.update', $auteur) : route('gestion.auteurs.store') }}">
            @csrf
            @if($auteur->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input id="prenom" name="prenom" value="{{ old('prenom', $auteur->prenom) }}"
                           class="form-control @error('prenom') is-invalid @enderror">
                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                    <input id="nom" name="nom" value="{{ old('nom', $auteur->nom) }}"
                           class="form-control @error('nom') is-invalid @enderror" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="nationalite" class="form-label">Nationalité <span class="text-danger">*</span></label>
                    <input id="nationalite" name="nationalite" value="{{ old('nationalite', $auteur->nationalite) }}"
                           class="form-control @error('nationalite') is-invalid @enderror" required>
                    @error('nationalite') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="date_naissance" class="form-label">Date de naissance</label>
                    <input id="date_naissance" type="date" name="date_naissance"
                           value="{{ old('date_naissance', $auteur->date_naissance?->format('Y-m-d')) }}"
                           class="form-control @error('date_naissance') is-invalid @enderror">
                    @error('date_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="biographie" class="form-label">Biographie</label>
                    <textarea id="biographie" name="biographie" rows="5"
                              class="form-control @error('biographie') is-invalid @enderror">{{ old('biographie', $auteur->biographie) }}</textarea>
                    @error('biographie') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="photo" class="form-label">Photo de l’auteur</label>
                    @if($auteur->photo)
                        <div class="mb-2">
                            <img class="author-avatar-image" src="{{ asset('storage/'.$auteur->photo) }}"
                                 alt="Photo actuelle de {{ $auteur->nom_complet }}">
                        </div>
                    @endif
                    <input id="photo" type="file" name="photo" accept="image/*"
                           class="form-control @error('photo') is-invalid @enderror">
                    <div class="form-text">JPG, PNG ou WebP, 5 Mo maximum. Laissez vide pour conserver la photo actuelle.</div>
                    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        {{ $auteur->exists ? 'Enregistrer les modifications' : 'Créer l’auteur' }}
                    </button>
                    <a href="{{ route('gestion.auteurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
