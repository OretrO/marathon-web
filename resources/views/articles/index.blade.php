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

    <style>
        .articles-page {
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--spacing-xl);
        }

        .articles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-xl);
            padding-bottom: var(--spacing-md);
            border-bottom: 2px solid var(--accent-orange, #ff6b35);
        }

        .articles-header h1 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 2rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .search-container {
            margin-bottom: var(--spacing-xl);
        }

        .search-form {
            display: flex;
            gap: var(--spacing-md);
            flex-wrap: wrap;
            align-items: center;
        }

        .search-input-wrapper {
            flex: 1;
            min-width: 280px;
            position: relative;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted, #6e7681);
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 1px solid var(--dark-border, #1e3a5f);
            border-radius: var(--radius-sm, 6px);
            font-size: 1rem;
            font-family: var(--font-body);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--dark-elevated, #0f2744);
            color: var(--text-primary, #f0f6fc);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--accent-orange, #ff6b35);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.15);
        }

        .search-input::placeholder {
            color: var(--text-muted, #6e7681);
        }

        .search-results-info {
            color: var(--text-secondary, #8b949e);
            margin-bottom: var(--spacing-lg);
            font-size: 0.95rem;
        }

        .search-results-info strong {
            color: var(--accent-orange, #ff6b35);
        }

        .articles-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: var(--spacing-lg, 1.5rem);
        }

        @media (max-width: 768px) {
            .articles-header {
                flex-direction: column;
                gap: var(--spacing-md);
                text-align: center;
            }

            .search-form {
                flex-direction: column;
            }

            .search-input-wrapper {
                width: 100%;
            }

            .articles-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
