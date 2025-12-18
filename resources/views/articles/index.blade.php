@extends('components.layout.app')

@section('contenu')
    <div class="container articles-page">
        <div class="articles-header animate-fade-in-up">
            <h1>
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 12px; color: var(--accent-orange);">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                Articles
            </h1>
            @auth
                <a href="{{ route('articles.create') }}" class="bb-btn bb-btn--primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Créer un article
                </a>
            @endauth
        </div>

        <!-- Formulaire de recherche -->
        <div class="search-container animate-fade-in-up delay-100">
            <form action="{{ route('articles.index') }}" method="GET" class="search-form">
                <div class="search-input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="search-icon">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        name="query"
                        placeholder="Rechercher un article..."
                        value="{{ $searchQuery ?? '' }}"
                        class="search-input"
                    >
                </div>
                <button type="submit" class="bb-btn bb-btn--primary">Rechercher</button>
                @if(isset($searchQuery) && $searchQuery)
                    <a href="{{ route('articles.index') }}" class="bb-btn bb-btn--secondary">Réinitialiser</a>
                @endif
            </form>
        </div>

        @if(isset($searchQuery) && $searchQuery)
            <p class="search-results-info animate-fade-in-up delay-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 6px;">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Résultats pour : <strong>{{ $searchQuery }}</strong>
            </p>
        @endif

        @if($articles->count() > 0)
            <div class="articles-list">
                @foreach($articles as $article)
                    @include('components.card-article', ['article' => $article])
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bb-empty-state animate-fade-in-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="bb-empty-state__icon">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <h3 class="bb-empty-state__title">Aucun article disponible</h3>
                <p class="bb-empty-state__description">Soyez le premier à partager votre passion pour le blues !</p>
                @auth
                    <a href="{{ route('articles.create') }}" class="bb-btn bb-btn--primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Créer un article
                    </a>
                @endauth
            </div>
        @endif
    </div>

    
@endsection
