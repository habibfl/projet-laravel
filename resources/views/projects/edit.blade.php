@extends('layouts.app')

@section('title', 'Modifier le projet')

@section('content')
<div class="form-container">
    <a href="{{ route('projects.index') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 12L6 8l4-4"/>
        </svg>
        Retour
    </a>

    <h1 class="section-title">Modifier le projet</h1>
    
    <div class="form-card">
        <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="libelle" class="form-label">Titre</label>
                <input type="text" name="libelle" id="libelle" class="form-control" value="{{ old('libelle', $project->libelle) }}" required>
                @error('libelle')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" required>{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="technologies" class="form-label">Technologies</label>
                <input type="text" name="technologies" id="technologies" class="form-control" value="{{ old('technologies', $project->technologies) }}" placeholder="Laravel, Vue.js, MySQL">
            </div>

            <div class="form-group">
                <label for="url" class="form-label">URL</label>
                <input type="url" name="url" id="url" class="form-control" value="{{ old('url', $project->url) }}" placeholder="https://exemple.com">
            </div>

            <div class="form-group">
                <label for="date_realisation" class="form-label">Date de réalisation</label>
                <input type="date" name="date_realisation" id="date_realisation" class="form-control" value="{{ old('date_realisation', $project->date_realisation) }}">
            </div>

            @if($project->image)
                <div class="form-group">
                    <label class="form-label">Image actuelle</label>
                    <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->libelle }}" style="max-width: 200px; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                </div>
            @endif

            <div class="form-group">
                <label for="image" class="form-label">Nouvelle image</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                @error('image')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection