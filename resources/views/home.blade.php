@php
    use App\Models\Article;
    use Illuminate\Support\Str;
@endphp

@extends("components.layout.app")

@section('contenu')
    {{-- Conteneur principal défini dans le CSS --}}
    <div class="main-content">

        {{-- 1. HEADER PROFIL (Utilisation du style .welcome-section pour l'effet Wow) --}}
        <div class="welcome-section">
            {{-- Icône/Avatar --}}
            <div class="welcome-icon" style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; padding: 0;">
                @if(isset($user->avatar))
                    <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: var(--dark-bg); font-weight: bold;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif
            </div>

            <div class="welcome-content">
                <div class="welcome-text">
                    <h1>Bonjour, <span class="highlight">{{ $user->name }}</span></h1>
                    <div class="welcome-subtitle">
                        <span style="color: var(--accent-orange); font-weight: bold;">{{ $user->suiveurs_count ?? 0 }}</span> abonnés
                        &nbsp;&bull;&nbsp;
                        <span style="color: var(--accent-orange); font-weight: bold;">{{ $user->suivis_count ?? 0 }}</span> abonnements
                    </div>
                </div>

                {{-- Bouton d'action Profil --}}
                @auth
                    @if(auth()->id() !== $user->id)
                        <form action="{{ route('users.follow', $user) }}" method="POST">
                            @csrf
                            @if($user->estSuiviPar(auth()->id()))
                                <button type="submit" class="btn btn-secondary">Ne plus suivre</button>
                            @else
                                <button type="submit" class="btn btn-primary">Suivre</button>
                            @endif
                        </form>
                    @endif
                @endauth
            </div>
        </div>

        {{-- 2. LAYOUT PRINCIPAL (Sidebar + Contenu) --}}
        {{-- On utilise .accueil-container qui est déjà en grid 250px 1fr dans le CSS,
             mais on l'élargit un peu pour les suggestions --}}
        <div class="accueil-container" style="grid-template-columns: 320px 1fr;">

            {{-- COLONNE GAUCHE : SUGGESTIONS (Style .filters-section pour le sticky et le fond) --}}
            <aside class="filters-section">
                <h2>Suggestions</h2>

                @if(isset($characteristicName) && $characteristicName)
                    <div style="margin-bottom: var(--spacing-lg); font-size: 0.9rem; color: var(--text-muted);">
                        Basé sur votre rythme favori : <br>
                        <span style="color: var(--accent-orange);">{{ $characteristicName }}</span>
                    </div>
                @endif

                @if(isset($similarUsers) && $similarUsers->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: var(--spacing-md);">
                        @foreach($similarUsers as $simUser)
                            <div style="background: var(--dark-elevated); padding: var(--spacing-md); border-radius: var(--radius-sm); border: 1px solid var(--dark-border);">
                                <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                                    {{-- Avatar Mini --}}
                                    <div style="width: 32px; height: 32px; background: var(--blues-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white;">
                                        {{ substr($simUser->name, 0, 1) }}
                                    </div>

                                    <div style="overflow: hidden;">
                                        <a href="{{ route('users.show', $simUser) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600; display: block;">
                                            {{ $simUser->name }}
                                        </a>
                                        @if(isset($simUser->articles_count))
                                            <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $simUser->articles_count }} articles</span>
                                        @endif
                                    </div>
                                </div>

                                <form action="{{ route('users.follow', $simUser) }}" method="POST">
                                    @csrf
                                    @if($simUser->estSuiviPar(auth()->id()))
                                        <button type="submit" class="btn btn-secondary" style="width: 100%; padding: 0.5rem; font-size: 0.75rem;">Suivi</button>
                                    @else
                                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.5rem; font-size: 0.75rem;">Suivre</button>
                                    @endif
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="empty-state">Aucune suggestion pour le moment.</p>
                @endif
            </aside>

            {{-- COLONNE DROITE : ARTICLES FAVORIS --}}
            <div class="articles-content">
                <div class="articles-header">
                    <h1>Articles favoris ❤️</h1>
                    <span class="badge badge-warning">{{ $user->likes->where('en_ligne', true)->count() }} Articles</span>
                </div>

                <div class="articles-grid">
                    @forelse($user->likes->where('en_ligne', true) as $article)
                        <article class="article-card">
                            {{-- Image --}}
                            <div class="article-card-image">
                                @if($article->image)
                                    <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
                                @else
                                    <div class="article-card-image-placeholder">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                        <span>Sans image</span>
                                    </div>
                                @endif
                                <div class="article-badge">Favori</div>
                            </div>

                            {{-- Contenu --}}
                            <div class="article-card-content">
                                <h3 class="article-card-title">{{ $article->titre }}</h3>

                                <div class="article-card-resume">
                                    {{ Str::limit(strip_tags(Str::markdown($article->contenu ?? '')), 100) }}
                                </div>

                                <div class="article-card-meta">
                                    <div class="article-meta-item">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        <span class="article-meta-label">{{ $article->user->name ?? 'Anonyme' }}</span>
                                    </div>
                                    <div class="article-meta-item">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        <span>{{ $article->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>

                                <a href="{{ route('articles.show', $article) }}" class="article-btn-detail">
                                    Lire l'article
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="no-articles" style="grid-column: 1 / -1;">
                            <p>Vous n'avez pas encore aimé d'articles.</p>
                            <a href="{{ route('articles.index') }}" class="btn btn-primary mt-2">Explorer les articles</a>
                        </div>
                    @endforelse
                </div>
            </div>

        </div> {{-- Fin accueil-container --}}
    </div> {{-- Fin main-content --}}
@endsection