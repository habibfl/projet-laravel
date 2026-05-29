@extends('layouts.app')

@section('title', 'Compétences')

@section('content')
<h1 class="section-title">Compétences</h1>

@if($competences->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon">⭐</div>
        <p class="empty-state-text">Aucune compétence pour le moment</p>
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('competences.create') }}" class="btn btn-primary">Créer une compétence</a>
            @endif
        @endauth
    </div>
@else
    <div class="grid">
        @foreach($competences as $competence)
            <div class="card">
                @if($competence->image)
                    <img src="{{ asset('images/' . $competence->image) }}" alt="{{ $competence->libelle }}" class="card-image">
                @else
                    <div class="card-image"></div>
                @endif
                
                <div class="card-content">
                    <a href="{{ route('competences.show', $competence) }}" class="card-title">
                        {{ $competence->libelle }}
                    </a>
                    
                    @if($competence->niveau)
                        <p class="card-meta">{{ $competence->niveau }}</p>
                    @endif
                    
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <div class="card-actions">
                                <a href="{{ route('competences.edit', $competence) }}" class="btn btn-warning btn-sm">Modifier</a>
                                <form action="{{ route('competences.destroy', $competence) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Supprimer cette compétence ?');">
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