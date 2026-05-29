@extends('layouts.app')

@section('title', $competence->libelle)

@section('content')
<div class="detail-container">
    <a href="{{ route('competences.index') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 12L6 8l4-4"/>
        </svg>
        Retour
    </a>

    <div class="detail-card">
        <h1>{{ $competence->libelle }}</h1>
        
        @if($competence->image)
            <img src="{{ asset('images/' . $competence->image) }}" alt="{{ $competence->libelle }}" class="detail-image">
        @endif

        <div class="detail-section">
            <div class="detail-label">Description</div>
            <div class="detail-value">{{ $competence->description }}</div>
        </div>

        @if($competence->niveau)
            <div class="detail-section">
                <div class="detail-label">Niveau de maîtrise</div>
                <div class="detail-value">{{ $competence->niveau }}</div>
            </div>
        @endif

        @if($competence->categorie)
            <div class="detail-section">
                <div class="detail-label">Catégorie</div>
                <div class="detail-value">{{ $competence->categorie }}</div>
            </div>
        @endif

        <div class="detail-section">
            <div class="detail-label">Créée le</div>
            <div class="detail-value">{{ $competence->created_at->format('d/m/Y à H:i') }}</div>
        </div>

        @if($competence->updated_at != $competence->created_at)
            <div class="detail-section">
                <div class="detail-label">Modifiée le</div>
                <div class="detail-value">{{ $competence->updated_at->format('d/m/Y à H:i') }}</div>
            </div>
        @endif

        @auth
            @if(auth()->user()->role === 'admin')
                <div style="display: flex; gap: 0.75rem; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                    <a href="{{ route('competences.edit', $competence) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('competences.destroy', $competence) }}" method="POST" onsubmit="return confirm('Supprimer cette compétence ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</div>
@endsection