@extends('components.layout.app')

@section('contenu')
    <div class="user-profile-page">
        {{-- EN-TÊTE DU PROFIL --}}
        <div class="profile-header-card animate-fade-in-up">
            <div class="profile-avatar-section">
                <div class="profile-avatar-large">
                    @if(isset($user->avatar))
                        <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ substr($user->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="profile-avatar-glow"></div>
            </div>
            
            <div class="profile-info-section">
                <h1 class="profile-name">{{ $user->name }}</h1>

                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-value">{{ $user->suiveurs_count }}</span>
                        <span class="stat-label">abonnés</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">{{ $user->suivis_count }}</span>
                        <span class="stat-label">abonnements</span>
                    </div>
                </div>

                @auth
                    @if(auth()->id() !== $user->id)
                        <form action="{{ route('users.follow', $user) }}" method="POST" class="profile-action">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            @if($user->estSuiviPar(auth()->id()))
                                <button type="submit" class="bb-btn bb-btn--secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="8.5" cy="7" r="4"></circle>
                                        <line x1="18" y1="8" x2="23" y2="8"></line>
                                    </svg>
                                    Ne plus suivre
                                </button>
                            @else
                                <button type="submit" class="bb-btn bb-btn--primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="8.5" cy="7" r="4"></circle>
                                        <line x1="20" y1="8" x2="20" y2="14"></line>
                                        <line x1="23" y1="11" x2="17" y2="11"></line>
                                    </svg>
                                    Suivre
                                </button>
                            @endif
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="bb-btn bb-btn--outline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <polyline points="10 17 15 12 10 7"></polyline>
                            <line x1="15" y1="12" x2="3" y2="12"></line>
                        </svg>
                        Se connecter pour suivre
                    </a>
                @endauth
            </div>
        </div>

        {{-- PRÉFÉRENCES --}}
        <div class="preferences-section animate-fade-in-up delay-100">
            <div class="preference-card">
                <div class="preference-header">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <h3>Ses Rythmes</h3>
                </div>
                <div class="preference-badges">
                    @forelse($user->rythmes as $rythme)
                        <span class="bb-badge bb-badge--primary">{{ $rythme->nom }}</span>
                    @empty
                        <span class="text-muted">Aucun rythme défini.</span>
                    @endforelse
                </div>
            </div>
            
            <div class="preference-card">
                <div class="preference-header">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
                        <line x1="9" y1="9" x2="9.01" y2="9"></line>
                        <line x1="15" y1="9" x2="15.01" y2="9"></line>
                    </svg>
                    <h3>Ses Ambiances</h3>
                </div>
                <div class="preference-badges">
                    @forelse($user->ambiances as $ambiance)
                        <span class="bb-badge bb-badge--warning">{{ $ambiance->nom }}</span>
                    @empty
                        <span class="text-muted">Aucune ambiance définie.</span>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ARTICLES AIMÉS --}}
        <div class="liked-articles-section animate-fade-in-up delay-200">
            <div class="section-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="var(--accent-orange)" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <h3>Articles qu'il aime</h3>
            </div>
            
            <div class="liked-articles-grid">
                @forelse($user->likes as $article)
                    <a href="{{ route('articles.show', $article) }}" class="liked-article-card">
                        <h4>{{ $article->titre }}</h4>
                        <p>{{ Str::limit($article->resume ?? $article->texte, 80) }}</p>
                        <span class="read-more">
                            Lire
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </span>
                    </a>
                @empty
                    <div class="empty-state-inline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <p>Cet utilisateur n'a pas encore liké d'articles.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    
@endsection