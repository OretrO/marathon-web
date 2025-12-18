@extends('components.layout.app')

@section('contenu')
<div class="profile-container">
    <!-- Header du profil -->
    <div class="profile-header">
        <div class="profile-header-bg"></div>
        <div class="profile-header-content">
            <div class="profile-avatar">
                <img src="{{ $user['avatar_url'] }}" alt="Avatar de {{ $user['name'] }}">
                <div class="profile-avatar-glow"></div>
            </div>
            <div class="profile-info">
                <h1 class="profile-name">{{ $user['name'] }}</h1>
                <div class="profile-stats">
                    <div class="stat">
                        <span class="stat-value">{{ $user['followers_count'] }}</span>
                        <span class="stat-label">Abonnées</span>
                    </div>
                    <div class="stat">
                        <span class="stat-value">{{ $user['following_count'] }}</span>
                        <span class="stat-label">Abonnement</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu du profil -->
    <div class="profile-content">
        <!-- Articles publiés -->
        <section class="profile-section">
            <div class="section-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <h2>Articles publiés</h2>
            </div>
            <div class="section-content">
                @if(count($articles['data']) === 0)
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        <p>Aucun article publié.</p>
                    </div>
                @else
                    <div class="articles-list-profile">
                        @foreach($articles['data'] as $a)
                            <a href="{{ route('articles.show', $a['id']) }}" class="article-item">
                                <div class="article-item-content">
                                    <h3>{{ $a['title'] }}</h3>
                                    <p>{{ $a['excerpt'] }}</p>
                                    <span class="article-date">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        {{ $a['published_at'] }}
                                    </span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="article-arrow">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        @if(!empty($drafts))
        <!-- Brouillons -->
        <section class="profile-section">
            <div class="section-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                <h2>Brouillons</h2>
            </div>
            <div class="section-content">
                @if(count($drafts) === 0)
                    <div class="empty-state">
                        <p>Aucun brouillon en cours.</p>
                    </div>
                @else
                    <div class="drafts-list">
                        @foreach($drafts as $d)
                            <div class="draft-item">
                                <div class="draft-badge">Brouillon</div>
                                <h3>{{ $d['title'] }}</h3>
                                <p>{{ $d['excerpt'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @endif

        @if(!empty($liked_articles))
        <!-- Articles aimés -->
        <section class="profile-section">
            <div class="section-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <h2>Articles aimés</h2>
            </div>
            <div class="section-content">
                @if(count($liked_articles) === 0)
                    <div class="empty-state">
                        <p>Aucun article aimé.</p>
                    </div>
                @else
                    <div class="articles-list-profile">
                        @foreach($liked_articles as $l)
                            <a href="{{ route('articles.show', $l['id']) }}" class="article-item">
                                <div class="article-item-content">
                                    <h3>{{ $l['title'] }}</h3>
                                    <p>{{ $l['excerpt'] }}</p>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="article-arrow">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @endif

        @if(!empty($following))
        <!-- Personnes suivies -->
        <section class="profile-section">
            <div class="section-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <h2>Personnes suivies</h2>
            </div>
            <div class="section-content">
                @if(count($following) === 0)
                    <div class="empty-state">
                        <p>Vous ne suivez personne.</p>
                    </div>
                @else
                    <div class="following-grid">
                        @foreach($following as $f)
                            <a href="/users/{{ $f['id'] }}" class="following-item">
                                <img src="{{ $f['avatar_url'] }}" alt="Avatar">
                                <span>{{ $f['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @endif

        @auth
            @if(auth()->id() === $user['id'])
            <!-- Modifier le profil -->
            <section class="profile-section profile-edit">
                <div class="section-header">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                    <h2>Modifier mon profil</h2>
                </div>
                <div class="section-content">
                    @if(session('status'))
                        <div class="alert alert-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('users.update', $user['id']) }}" class="profile-form" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PATCH')

                        <div class="form-group">
                            <label for="name">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Nom
                            </label>
                            <input type="text" id="name" name="name" value="{{ $user['name'] }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="avatar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                Avatar (Fichier image)
                            </label>
                            <input type="file" id="avatar" name="avatar" class="form-control" accept="image/*">
                            @if(!empty($user['avatar_url']))
                                <div style="margin-top: 10px;">
                                    <img src="{{ $user['avatar_url'] }}" alt="Avatar actuel" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                                    <small style="display: block; margin-top: 5px; color: var(--text-muted);">Avatar actuel</small>
                                </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="avatar_url">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                </svg>
                                Ou URL d'avatar
                            </label>
                            <input type="url" id="avatar_url" name="avatar_url" class="form-control" placeholder="https://exemple.com/avatar.jpg">
                            <small style="color: var(--text-muted);">Si vous téléchargez un fichier, l'URL sera ignorée</small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>
                            Enregistrer
                        </button>
                    </form>
                </div>
            </section>
            @endif
        @endauth

        @auth
            @if(auth()->id() !== $user['id'])
            <!-- Suivre / Ne plus suivre -->
            <section class="profile-section">
                <div class="section-content">
                    <form method="POST" action="{{ route('users.follow', $user['id']) }}" class="follow-form">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-follow">
                            {{ $is_following ?? false ? 'Ne plus suivre' : 'Suivre' }}
                        </button>
                    </form>
                </div>
            </section>
            @endif
        @endauth

        @if(!empty($notifications) && count($notifications) > 0)
        <!-- Notifications -->
        <section class="profile-section">
            <div class="section-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <h2>Notifications</h2>
                <span class="notification-badge">{{ count($notifications) }}</span>
            </div>
            <div class="section-content">
                <div class="notifications-list">
                    @foreach($notifications as $notif)
                        <a href="{{ route('articles.show', $notif['article_id']) }}" class="notification-item">
                            <div class="notification-dot"></div>
                            <div class="notification-content">
                                @if($notif['type'] === 'article')
                                    <p class="notification-author">{{ $notif['author_name'] }} a publié un nouvel article</p>
                                    <h4 class="notification-title">{{ $notif['article_title'] }}</h4>
                                    <p class="notification-excerpt">{{ $notif['article_excerpt'] }}</p>
                                @elseif($notif['type'] === 'like')
                                    <p class="notification-author">{{ $notif['user_name'] }} a aimé votre article</p>
                                    <h4 class="notification-title">{{ $notif['article_title'] }}</h4>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="display: inline; margin-right: 5px;">
                                        <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
                                    </svg>
                                @elseif($notif['type'] === 'comment')
                                    <p class="notification-author">{{ $notif['user_name'] }} a commenté votre article</p>
                                    <h4 class="notification-title">{{ $notif['article_title'] }}</h4>
                                    <p class="notification-excerpt">{{ $notif['comment_excerpt'] }}</p>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline; margin-right: 5px;">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                @endif
                                <span class="notification-time">{{ $notif['created_at'] }}</span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="notification-arrow">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    </div>
</div>


@endsection
