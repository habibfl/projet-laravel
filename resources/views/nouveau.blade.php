@extends('layouts.app')

@section('title', 'Nouveau')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <h1 class="section-title">Que souhaitez-vous créer ?</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">
        <a href="{{ route('projects.create') }}" style="text-decoration: none;">
            <div class="card" style="height: 100%; transition: var(--transition);">
                <div class="card-content" style="padding: 3rem 2rem; text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--color-accent); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3h18v18H3zM9 3v18"/>
                        </svg>
                    </div>
                    <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-text-primary);">Créer un projet</h2>
                    <p style="color: var(--color-text-secondary); font-size: 1rem; line-height: 1.6; margin-bottom: 2rem;">
                        Ajoutez une nouvelle réalisation technique ou créative à votre portfolio
                    </p>
                    <div class="btn btn-primary" style="display: inline-flex;">
                        Commencer
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 0.5rem;">
                            <path d="M6 4l4 4-4 4"/>
                        </svg>
                    </div>
                </div>
            </div>
        </a>

        <a href="{{ route('competences.create') }}" style="text-decoration: none;">
            <div class="card" style="height: 100%; transition: var(--transition);">
                <div class="card-content" style="padding: 3rem 2rem; text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--color-accent); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </div>
                    <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-text-primary);">Créer une compétence</h2>
                    <p style="color: var(--color-text-secondary); font-size: 1rem; line-height: 1.6; margin-bottom: 2rem;">
                        Ajoutez une nouvelle compétence technique ou professionnelle
                    </p>
                    <div class="btn btn-primary" style="display: inline-flex;">
                        Commencer
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 0.5rem;">
                            <path d="M6 4l4 4-4 4"/>
                        </svg>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div style="text-align: center; margin-top: 3rem;">
        <a href="{{ route('home') }}" class="back-link">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 12L6 8l4-4"/>
            </svg>
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection