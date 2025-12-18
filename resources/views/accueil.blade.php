@extends('components.layout.app')

@section('contenu')
    @include('components.welcome')

    <div class="accueil-container-full">
        <!-- Liste des articles -->
        <div class="articles-section">
            <div class="section-header-accueil">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="section-icon">
                    <circle cx="5.5" cy="17.5" r="2.5"/>
                    <circle cx="17.5" cy="15.5" r="2.5"/>
                    <path d="M8 17V5l12-2v12"/>
                    <path d="M8 8l12-2"/>
                </svg>
                <h2>Les 10 articles les plus vus</h2>
            </div>

            @if($articles->count() > 0)
                <div class="articles-grid">
                    @foreach($articles as $article)
                        @include('components.card-article', ['article' => $article])
                    @endforeach
                </div>
            @else
                <div class="bb-empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="bb-empty-state__icon">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    <h3 class="bb-empty-state__title">Aucun article trouvé</h3>
                    <p class="bb-empty-state__description">Soyez le premier à partager votre passion pour le blues !</p>
                </div>
            @endif
        </div>
    </div>

    <style>
        .section-header-accueil {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: var(--spacing-xl, 2rem);
            padding-bottom: var(--spacing-md, 1rem);
            border-bottom: 2px solid var(--accent-orange, #ff6b35);
        }

        .section-header-accueil h2 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 1.5rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
        }

        .section-icon {
            color: var(--accent-orange, #ff6b35);
        }
    </style>
@endsection

