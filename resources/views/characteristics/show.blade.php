@extends('components.layout.app')

@section('contenu')
    <div class="characteristic-detail-page">
        <div class="characteristic-header animate-fade-in-up">
            <a href="{{ $characteristic['type'] === 'rythme' ? route('rythmes.index') : route('accessibilites.index') }}" class="back-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Retour
            </a>
            <h1>
                <div class="characteristic-badge">
                    @if($characteristic['type'] === 'rythme')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
                            <line x1="9" y1="9" x2="9.01" y2="9"></line>
                            <line x1="15" y1="9" x2="15.01" y2="9"></line>
                        </svg>
                    @endif
                </div>
                <span class="characteristic-type">{{ ucfirst($characteristic['type']) }}</span>
                <span class="characteristic-separator">:</span>
                <span class="characteristic-name">{{ $characteristic['texte'] }}</span>
            </h1>
        </div>

        @if(count($articles['data']) === 0)
            <div class="bb-empty-state animate-fade-in-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="bb-empty-state__icon">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <h3 class="bb-empty-state__title">Aucun article associé</h3>
                <p class="bb-empty-state__description">Il n'y a pas encore d'articles avec cette caractéristique.</p>
            </div>
        @else
            <div class="articles-list animate-fade-in-up delay-100">
                @foreach($articles['data'] as $a)
                    <a href="{{ route('articles.show', $a['id']) }}" class="article-list-item">
                        <div class="article-list-item__content">
                            <h3 class="article-list-item__title">{{ $a['title'] }}</h3>
                            <p class="article-list-item__excerpt">{{ $a['excerpt'] }}</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="article-list-item__arrow">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </a>
                @endforeach
            </div>

            @if(isset($articles['meta']) && $articles['meta']['last_page'] > 1)
                <div class="pagination-info animate-fade-in-up delay-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="3" y1="9" x2="21" y2="9"></line>
                        <line x1="9" y1="21" x2="9" y2="9"></line>
                    </svg>
                    Page <strong>{{ $articles['meta']['current_page'] }}</strong> sur <strong>{{ $articles['meta']['last_page'] }}</strong>
                </div>
            @endif
        @endif
    </div>

    
@endsection
