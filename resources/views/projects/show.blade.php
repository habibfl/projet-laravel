@extends('layouts.app')

@section('title', $project->libelle)

@section('content')
<div class="detail-container">
    <a href="{{ route('projects.index') }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 12L6 8l4-4"/>
        </svg>
        Retour
    </a>

    <div class="detail-card">
        <h1>{{ $project->libelle }}</h1>
        
        @if($project->image)
            <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->libelle }}" class="detail-image">
        @endif

        <div class="detail-section">
            <div class="detail-label">Description</div>
            <div class="detail-value">{{ $project->description }}</div>
        </div>

        @if($project->technologies)
            <div class="detail-section">
                <div class="detail-label">Technologies</div>
                <div class="detail-value">{{ $project->technologies }}</div>
            </div>
        @endif

        @if($project->url)
            <div class="detail-section">
                <div class="detail-label">Lien</div>
                <div class="detail-value">
                    <a href="{{ $project->url }}" target="_blank" style="color: var(--color-accent); text-decoration: none;">{{ $project->url }}</a>
                </div>
            </div>
        @endif

        @if($project->date_realisation)
            <div class="detail-section">
                <div class="detail-label">Date de réalisation</div>
                <div class="detail-value">{{ date('d/m/Y', strtotime($project->date_realisation)) }}</div>
            </div>
        @endif

        <div class="detail-section">
            <div class="detail-label">Créé le</div>
            <div class="detail-value">{{ $project->created_at->format('d/m/Y à H:i') }}</div>
        </div>

        @if($project->updated_at != $project->created_at)
            <div class="detail-section">
                <div class="detail-label">Modifié le</div>
                <div class="detail-value">{{ $project->updated_at->format('d/m/Y à H:i') }}</div>
            </div>
        @endif

        @auth
            @if(auth()->user()->role === 'admin')
                <div style="display: flex; gap: 0.75rem; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Supprimer ce projet ?');">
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