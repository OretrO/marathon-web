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
                        <span class="stat-label">Followers</span>
                    </div>
                    <div class="stat">
                        <span class="stat-value">{{ $user['following_count'] }}</span>
                        <span class="stat-label">Following</span>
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
                        @csrf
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
                        @csrf
                        <button type="submit" class="btn btn-follow">
                            {{ $is_following ?? false ? 'Ne plus suivre' : 'Suivre' }}
                        </button>
                    </form>
                </div>
            </section>
            @endif
        @endauth

        @if(!empty($notifications) && count($notifications) > 0)
        <!-- Nouveaux articles des personnes suivies -->
        <section class="profile-section">
            <div class="section-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <h2>Nouveaux articles</h2>
                <span class="notification-badge">{{ count($notifications) }}</span>
            </div>
            <div class="section-content">
                <div class="notifications-list">
                    @foreach($notifications as $notif)
                        <a href="{{ route('articles.show', $notif['article_id']) }}" class="notification-item">
                            <div class="notification-dot"></div>
                            <div class="notification-content">
                                <p class="notification-author">{{ $notif['author_name'] }} a publié un nouvel article</p>
                                <h4 class="notification-title">{{ $notif['article_title'] }}</h4>
                                <p class="notification-excerpt">{{ $notif['article_excerpt'] }}</p>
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

<style>
/* Profile Container */
.profile-container {
    max-width: 900px;
    margin: 0 auto;
    animation: fadeIn 0.5s ease-out;
}

/* Profile Header */
.profile-header {
    position: relative;
    border-radius: var(--radius-lg);
    overflow: hidden;
    margin-bottom: var(--spacing-xl);
}

.profile-header-bg {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--blues-deep) 0%, var(--blues-primary) 50%, var(--accent-orange) 100%);
    opacity: 0.8;
}

.profile-header-content {
    position: relative;
    display: flex;
    align-items: center;
    gap: var(--spacing-xl);
    padding: var(--spacing-2xl);
}

.profile-avatar {
    position: relative;
    flex-shrink: 0;
}

.profile-avatar img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid rgba(255, 255, 255, 0.3);
    object-fit: cover;
    position: relative;
    z-index: 1;
}

.profile-avatar-glow {
    position: absolute;
    inset: -10px;
    background: radial-gradient(circle, rgba(255, 107, 53, 0.4) 0%, transparent 70%);
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

.profile-info {
    flex: 1;
}

.profile-name {
    font-family: var(--font-display);
    font-size: 2.5rem;
    color: var(--text-primary);
    margin-bottom: var(--spacing-md);
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.profile-stats {
    display: flex;
    gap: var(--spacing-xl);
}

.stat {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: var(--spacing-md) var(--spacing-lg);
    background: rgba(255, 255, 255, 0.1);
    border-radius: var(--radius-md);
    backdrop-filter: blur(10px);
}

.stat-value {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.stat-label {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.7);
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Profile Content */
.profile-content {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-xl);
}

/* Profile Sections */
.profile-section {
    background: linear-gradient(145deg, var(--dark-elevated) 0%, var(--blues-deep) 100%);
    border: 1px solid rgba(37, 99, 235, 0.2);
    border-radius: var(--radius-lg);
    overflow: hidden;
    animation: slideUp 0.5s ease-out backwards;
}

.profile-section:nth-child(1) { animation-delay: 0.1s; }
.profile-section:nth-child(2) { animation-delay: 0.2s; }
.profile-section:nth-child(3) { animation-delay: 0.3s; }
.profile-section:nth-child(4) { animation-delay: 0.4s; }
.profile-section:nth-child(5) { animation-delay: 0.5s; }

.section-header {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-lg);
    background: rgba(37, 99, 235, 0.1);
    border-bottom: 1px solid rgba(37, 99, 235, 0.2);
}

.section-header svg {
    color: var(--accent-orange);
}

.section-header h2 {
    font-family: var(--font-display);
    font-size: 1.2rem;
    color: var(--text-primary);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
}

.section-content {
    padding: var(--spacing-lg);
}

/* Empty State */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: var(--spacing-2xl);
    color: var(--text-muted);
    text-align: center;
}

.empty-state svg {
    margin-bottom: var(--spacing-md);
    opacity: 0.5;
}

/* Articles List */
.articles-list-profile {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
}

.article-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-md);
    background: var(--glass-light);
    border: 1px solid var(--dark-border);
    border-radius: var(--radius-md);
    text-decoration: none;
    transition: var(--transition-base);
}

.article-item:hover {
    background: rgba(37, 99, 235, 0.15);
    border-color: var(--blues-medium);
    transform: translateX(8px);
}

.article-item-content {
    flex: 1;
}

.article-item h3 {
    font-family: var(--font-display);
    font-size: 1rem;
    color: var(--text-primary);
    margin-bottom: var(--spacing-xs);
    transition: var(--transition-fast);
}

.article-item:hover h3 {
    color: var(--accent-orange);
}

.article-item p {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin: 0;
    line-height: 1.4;
}

.article-date {
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-top: var(--spacing-xs);
}

.article-arrow {
    color: var(--text-muted);
    transition: var(--transition-base);
}

.article-item:hover .article-arrow {
    color: var(--accent-orange);
    transform: translateX(4px);
}

/* Drafts */
.drafts-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.draft-item {
    padding: var(--spacing-md);
    background: var(--glass-light);
    border: 1px dashed var(--dark-border);
    border-radius: var(--radius-md);
}

.draft-badge {
    display: inline-block;
    padding: var(--spacing-xs) var(--spacing-sm);
    background: var(--dark-bg);
    color: var(--text-muted);
    font-size: 0.7rem;
    font-family: var(--font-display);
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: var(--radius-sm);
    margin-bottom: var(--spacing-sm);
}

.draft-item h3 {
    font-family: var(--font-display);
    font-size: 1rem;
    color: var(--text-primary);
    margin-bottom: var(--spacing-xs);
}

.draft-item p {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin: 0;
}

/* Following Grid */
.following-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: var(--spacing-md);
}

.following-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: var(--spacing-sm);
    padding: var(--spacing-md);
    background: var(--glass-light);
    border: 1px solid var(--dark-border);
    border-radius: var(--radius-md);
    text-decoration: none;
    transition: var(--transition-base);
}

.following-item:hover {
    background: rgba(37, 99, 235, 0.15);
    border-color: var(--blues-medium);
    transform: translateY(-4px);
}

.following-item img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--dark-border);
    transition: var(--transition-base);
}

.following-item:hover img {
    border-color: var(--accent-orange);
}

.following-item span {
    font-size: 0.9rem;
    color: var(--text-primary);
    text-align: center;
}

/* Profile Edit Form */
.profile-form {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-lg);
    max-width: 500px;
}

.profile-form .form-group label {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
}

.profile-form .form-group label svg {
    color: var(--accent-orange);
}

/* Follow Button */
.btn-follow {
    display: inline-block;
    padding: var(--spacing-sm) var(--spacing-md);
    background: var(--accent-orange);
    color: #fff;
    font-size: 1rem;
    font-weight: 500;
    text-align: center;
    text-decoration: none;
    border: none;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: var(--transition-base);
}

.btn-follow:hover {
    background: rgba(255, 107, 53, 0.9);
}

/* Notifications */
.notifications-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: var(--spacing-md);
    padding: var(--spacing-md);
    background: var(--glass-light);
    border: 1px solid var(--dark-border);
    border-radius: var(--radius-md);
    text-decoration: none;
    transition: var(--transition-base);
}

.notification-item:hover {
    background: rgba(37, 99, 235, 0.15);
    border-color: var(--blues-medium);
}

.notification-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--accent-orange);
    flex-shrink: 0;
}

.notification-content {
    flex: 1;
}

.notification-author {
    font-size: 0.9rem;
    color: var(--text-primary);
    margin-bottom: var(--spacing-xs);
}

.notification-title {
    font-family: var(--font-display);
    font-size: 1rem;
    color: var(--text-primary);
    margin: 0;
}

.notification-excerpt {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin: 0;
}

.notification-time {
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-top: var(--spacing-xs);
}

.notification-arrow {
    color: var(--text-muted);
    transition: var(--transition-base);
}

.notification-item:hover .notification-arrow {
    color: var(--accent-orange);
    transform: translateX(4px);
}

/* Responsive */
@media (max-width: 768px) {
    .profile-header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-stats {
        justify-content: center;
    }
    
    .profile-name {
        font-size: 1.8rem;
    }
    
    .profile-avatar img {
        width: 100px;
        height: 100px;
    }
    
    .following-grid {
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>
@endsection
