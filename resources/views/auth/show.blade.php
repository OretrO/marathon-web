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
                            @csrf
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

    <style>
        .user-profile-page {
            max-width: 1000px;
            margin: 0 auto;
            padding: var(--spacing-xl, 2rem);
        }

        .profile-header-card {
            display: flex;
            gap: var(--spacing-xl, 2rem);
            padding: var(--spacing-xl, 2rem);
            background: var(--dark-elevated, #0f2744);
            border-radius: var(--radius-lg, 12px);
            border: 1px solid var(--dark-border, #1e3a5f);
            margin-bottom: var(--spacing-xl, 2rem);
        }

        .profile-avatar-section {
            position: relative;
        }

        .profile-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blues-primary, #1a4480), var(--blues-light, #3b82f6));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 3px solid var(--accent-orange, #ff6b35);
        }

        .profile-avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-avatar-large span {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 3rem;
            color: white;
            text-transform: uppercase;
        }

        .profile-avatar-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 107, 53, 0.2), transparent 70%);
            z-index: -1;
            animation: pulse-glow 2s ease-in-out infinite;
        }

        .profile-info-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .profile-name {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 2rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0 0 var(--spacing-md, 1rem) 0;
        }

        .profile-stats {
            display: flex;
            gap: var(--spacing-lg, 1.5rem);
            margin-bottom: var(--spacing-lg, 1.5rem);
        }

        .stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-value {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 1.5rem;
            color: var(--accent-orange, #ff6b35);
            font-weight: 700;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--text-muted, #6e7681);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .preferences-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--spacing-lg, 1.5rem);
            margin-bottom: var(--spacing-xl, 2rem);
        }

        .preference-card {
            padding: var(--spacing-lg, 1.5rem);
            background: var(--dark-elevated, #0f2744);
            border-radius: var(--radius-md, 8px);
            border: 1px solid var(--dark-border, #1e3a5f);
        }

        .preference-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: var(--spacing-md, 1rem);
            padding-bottom: var(--spacing-sm, 0.5rem);
            border-bottom: 1px solid var(--dark-border, #1e3a5f);
        }

        .preference-header svg {
            color: var(--blues-light, #3b82f6);
        }

        .preference-header h3 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 1rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        .preference-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .text-muted {
            color: var(--text-muted, #6e7681);
            font-size: 0.9rem;
        }

        .liked-articles-section {
            padding: var(--spacing-lg, 1.5rem);
            background: var(--dark-elevated, #0f2744);
            border-radius: var(--radius-lg, 12px);
            border: 1px solid var(--dark-border, #1e3a5f);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: var(--spacing-lg, 1.5rem);
            padding-bottom: var(--spacing-md, 1rem);
            border-bottom: 2px solid var(--accent-orange, #ff6b35);
        }

        .section-header h3 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 1.25rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        .liked-articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: var(--spacing-md, 1rem);
        }

        .liked-article-card {
            padding: var(--spacing-md, 1rem);
            background: var(--dark-surface, #0a1628);
            border: 1px solid var(--dark-border, #1e3a5f);
            border-radius: var(--radius-md, 8px);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .liked-article-card:hover {
            border-color: var(--accent-orange, #ff6b35);
            transform: translateY(-2px);
        }

        .liked-article-card h4 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 1rem;
            color: var(--text-primary, #f0f6fc);
            margin: 0 0 0.5rem 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .liked-article-card p {
            font-size: 0.9rem;
            color: var(--text-secondary, #8b949e);
            margin: 0 0 0.75rem 0;
            line-height: 1.5;
        }

        .liked-article-card .read-more {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.85rem;
            color: var(--accent-orange, #ff6b35);
            font-weight: 500;
        }

        .empty-state-inline {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: var(--spacing-xl, 2rem);
            color: var(--text-muted, #6e7681);
            text-align: center;
        }

        .empty-state-inline svg {
            opacity: 0.5;
        }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }

        @keyframes pulse-glow {
            0%, 100% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            50% { opacity: 0.6; transform: translate(-50%, -50%) scale(1.1); }
        }

        @media (max-width: 768px) {
            .user-profile-page {
                padding: var(--spacing-md, 1rem);
            }

            .profile-header-card {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .profile-stats {
                justify-content: center;
            }
        }
    </style>
@endsection