@extends('layouts.app')

@section('title', 'Projets')

@section('content')
<h1 class="section-title">Projets</h1>

@if($projects->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon">📁</div>
        <p class="empty-state-text">Aucun projet pour le moment</p>
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Créer un projet</a>
            @endif
        @endauth
    </div>
@else
    <div class="grid">
        @foreach($projects as $project)
            <div class="card">
                @if($project->image)
                    <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->libelle }}" class="card-image">
                @else
                    <div class="card-image"></div>
                @endif
                
                <div class="card-content">
                    <a href="{{ route('projects.show', $project) }}" class="card-title">
                        {{ $project->libelle }}
                    </a>
                    
                    @if($project->technologies)
                        <p class="card-meta">{{ $project->technologies }}</p>
                    @endif
                    
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <div class="card-actions">
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning btn-sm">Modifier</a>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Supprimer ce projet ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="width: 100%;">Supprimer</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection