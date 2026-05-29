@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="hero">
    <h1>Bienvenue sur mon portfolio</h1>
    <p class="subtitle">
        Découvrez mes projets et compétences à travers une collection soigneusement sélectionnée de réalisations professionnelles.
    </p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 3rem;">
    <a href="{{ route('projects.index') }}" style="text-decoration: none;">
        <div class="card" style="height: 100%;">
            <div class="card-content" style="padding: 2rem;">
                <div style="width: 48px; height: 48px; background: var(--color-accent); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3h18v18H3zM9 3v18"/>
                    </svg>
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-text-primary);">Projets</h3>
                <p style="color: var(--color-text-secondary); font-size: 0.9375rem; line-height: 1.5;">
                    Explorez mes réalisations techniques et créatives
                </p>
            </div>
        </div>
    </a>

    <a href="{{ route('competences.index') }}" style="text-decoration: none;">
        <div class="card" style="height: 100%;">
            <div class="card-content" style="padding: 2rem;">
                <div style="width: 48px; height: 48px; background: var(--color-accent); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-text-primary);">Compétences</h3>
                <p style="color: var(--color-text-secondary); font-size: 0.9375rem; line-height: 1.5;">
                    Découvrez mes domaines d'expertise et niveaux de maîtrise
                </p>
            </div>
        </div>
    </a>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('nouveau') }}" style="text-decoration: none;">
            <div class="card" style="height: 100%; border: 2px dashed var(--color-border);">
                <div class="card-content" style="padding: 2rem;">
                    <div style="width: 48px; height: 48px; background: var(--color-bg); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                    </div>
                    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-text-primary);">Ajouter</h3>
                    <p style="color: var(--color-text-secondary); font-size: 0.9375rem; line-height: 1.5;">
                        Créez un nouveau projet ou compétence
                    </p>
                </div>
            </div>
        </a>
    @endif
</div>
@endsection