@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <div class="articles-header">
            <h1>Articles</h1>
            @auth
                <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Créer un article</a>
            @endauth
        </div>

        <!-- Formulaire de recherche -->
        <div class="search-container">
            <form action="{{ route('articles.index') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="query"
                    placeholder="Rechercher un article..."
                    value="{{ $searchQuery ?? '' }}"
                    class="search-input"
                >
                <button type="submit" class="search-button">Rechercher</button>
                @if(isset($searchQuery) && $searchQuery)
                    <a href="{{ route('articles.index') }}" class="search-reset">Réinitialiser</a>
                @endif
            </form>
        </div>

        @if(isset($searchQuery) && $searchQuery)
            <p class="search-results-info">Résultats pour : <strong>{{ $searchQuery }}</strong></p>
        @endif

        @if($articles->count() > 0)
            <div class="articles-list">
                @foreach($articles as $article)
                    @include('components.card-article', ['article' => $article])
                @endforeach
            </div>
        @else
            <p>Aucun article disponible.</p>
        @endif
    </div>
@endsection
