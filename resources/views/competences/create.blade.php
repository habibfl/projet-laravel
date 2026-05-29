@extends('layouts.app')

@section('title', 'Nouvelle compétence')

@section('content')
<div class="form-container">
    <a href="{{ route('competences.index') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 12L6 8l4-4"/>
        </svg>
        Retour
    </a>

    <h1 class="section-title">Nouvelle compétence</h1>
    
    <div class="form-card">
        <form action="{{ route('competences.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="libelle" class="form-label">Titre</label>
                <input type="text" name="libelle" id="libelle" class="form-control" value="{{ old('libelle') }}" required>
                @error('libelle')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" required>{{ old('description') }}</textarea>
                @error('description')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="niveau" class="form-label">Niveau de maîtrise</label>
                <select name="niveau" id="niveau" class="form-control">
                    <option value="">Sélectionner un niveau</option>
                    <option value="Débutant" {{ old('niveau') == 'Débutant' ? 'selected' : '' }}>Débutant</option>
                    <option value="Intermédiaire" {{ old('niveau') == 'Intermédiaire' ? 'selected' : '' }}>Intermédiaire</option>
                    <option value="Avancé" {{ old('niveau') == 'Avancé' ? 'selected' : '' }}>Avancé</option>
                    <option value="Expert" {{ old('niveau') == 'Expert' ? 'selected' : '' }}>Expert</option>
                </select>
            </div>

            <div class="form-group">
                <label for="categorie" class="form-label">Catégorie</label>
                <input type="text" name="categorie" id="categorie" class="form-control" value="{{ old('categorie') }}" placeholder="Développement Web, Design, Gestion">
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                @error('image')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('competences.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection