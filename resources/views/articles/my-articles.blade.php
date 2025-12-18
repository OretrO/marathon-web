@extends('components.layout.app')

@section('contenu')
    <div class="my-articles-container">
        <div class="my-articles-header animate-fade-in-up">
            <h1>
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 12px; color: var(--accent-orange);">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                Mes articles
            </h1>
            <a href="{{ route('articles.create') }}" class="bb-btn bb-btn--primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Créer un article
            </a>
        </div>

        @if (session('success'))
            <div class="bb-alert bb-alert--success animate-fade-in-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if ($articles->isEmpty())
            <div class="bb-empty-state animate-fade-in-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="bb-empty-state__icon">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="12" y1="18" x2="12" y2="12"></line>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
                <h3 class="bb-empty-state__title">Vous n'avez pas encore créé d'articles</h3>
                <p class="bb-empty-state__description">Partagez votre passion pour le blues avec la communauté !</p>
                <a href="{{ route('articles.create') }}" class="bb-btn bb-btn--primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Créer votre premier article
                </a>
            </div>
        @else
            <div class="articles-list">
                @foreach ($articles as $article)
                    @include('components.card-article', ['article' => $article])
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .my-articles-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--spacing-xl, 2rem);
        }

        .my-articles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-xl, 2rem);
            padding-bottom: var(--spacing-md, 1rem);
            border-bottom: 2px solid var(--accent-orange, #ff6b35);
        }

        .my-articles-header h1 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 2rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
            display: flex;
            align-items: center;
        }

        @media (max-width: 768px) {
            .my-articles-container {
                padding: var(--spacing-md, 1rem);
            }

            .my-articles-header {
                flex-direction: column;
                gap: var(--spacing-md, 1rem);
                text-align: center;
            }
        }
    </style>
@endsection
