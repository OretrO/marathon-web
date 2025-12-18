<div class="article-card">
    <div class="article-card-image">
        @if($article->image)
            <img src="{{ asset($article->image) }}" 
                 alt="{{ $article->titre }}" 
                 onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'article-card-image-placeholder\'><svg xmlns=\'http://www.w3.org/2000/svg\' width=\'48\' height=\'48\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'1.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><circle cx=\'5.5\' cy=\'17.5\' r=\'2.5\'></ circle><circle cx=\'17.5\' cy=\'15.5\' r=\'2.5\'></circle><path d=\'M8 17V5l12-2v12\'></path><path d=\'M8 8l12-2\'></path></svg><span>Image non disponible</span></div>';">
        @else
            <div class="article-card-image-placeholder">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="5.5" cy="17.5" r="2.5"/>
                    <circle cx="17.5" cy="15.5" r="2.5"/>
                    <path d="M8 17V5l12-2v12"/>
                    <path d="M8 8l12-2"/>
                </svg>
                <span>Image non disponible</span>
            </div>
        @endif

        @if($article->rythme)
            <span class="article-badge">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polygon points="10 8 16 12 10 16 10 8"></polygon>
                </svg>
                {{ $article->rythme->texte ?? 'Rythme' }}
            </span>
        @endif

        @if(auth()->check() && $article->user_id === auth()->id() && !$article->en_ligne)
            <span class="article-badge-draft">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Brouillon
            </span>
        @endif
    </div>

    <div class="article-card-content">
        <h3 class="article-card-title">{{ $article->titre }}</h3>

        <p class="article-card-resume">{{ \Illuminate\Support\Str::limit($article->resume, 100) }}</p>

        <div class="article-card-meta">
            <div class="article-meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span class="article-meta-label">Auteur:</span>
                <span class="article-meta-value">{{ $article->editeur->name ?? 'Anonyme' }}</span>
            </div>
            <div class="article-meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <span class="article-meta-label">Vues:</span>
                <span class="article-meta-value">{{ $article->nb_vues }}</span>
            </div>
            <div class="article-meta-item">
                @php
                    $likes = App\Models\Like::where('article_id', $article->id)->where('nature', 1)->count();
                    $dislikes = App\Models\Like::where('article_id', $article->id)->where('nature', 0)->count();
                @endphp
                <span class="article-likes-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-like">
                        <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
                    </svg>
                    <span class="like-count-card">{{ $likes }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-dislike">
                        <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"></path>
                    </svg>
                    <span class="dislike-count-card">{{ $dislikes }}</span>
                </span>
            </div>
        </div>

        <div class="article-card-footer">
            @if($article->media)
                <div class="article-audio-player">
                    <audio id="audio-{{ $article->id }}" preload="metadata">
                        <source src="{{ asset($article->media) }}" type="audio/mpeg">
                    </audio>
                    <button class="audio-play-btn" onclick="toggleAudio({{ $article->id }})">
                        <svg class="play-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                        </svg>
                        <svg class="pause-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="display: none;">
                            <rect x="6" y="4" width="4" height="16"></rect>
                            <rect x="14" y="4" width="4" height="16"></rect>
                        </svg>
                    </button>
                    <div class="audio-progress-container">
                        <div class="audio-progress-bar" id="progress-{{ $article->id }}">
                            <div class="audio-progress-fill" id="progress-fill-{{ $article->id }}"></div>
                        </div>
                        <div class="audio-time">
                            <span id="current-time-{{ $article->id }}">0:00</span>
                            <span class="audio-time-separator"> - </span>
                            <span id="duration-{{ $article->id }}">0:00</span>
                        </div>
                    </div>
                    <button class="audio-volume-btn" onclick="toggleMute({{ $article->id }})">
                        <svg class="volume-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                            <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                        </svg>
                        <svg class="mute-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                            <line x1="23" y1="9" x2="17" y2="15"></line>
                            <line x1="17" y1="9" x2="23" y2="15"></line>
                        </svg>
                    </button>
                </div>
            @endif
            
            @if($article->rythme)
                <a href="{{ route('rythmes.show', $article->rythme->id) }}" class="article-tag">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="5.5" cy="17.5" r="2.5"/>
                        <circle cx="17.5" cy="15.5" r="2.5"/>
                        <path d="M8 17V5l12-2v12"/>
                    </svg>
                    {{ $article->rythme->texte }}
                </a>
            @endif
            @if($article->accessibilite)
                <a href="{{ route('accessibilites.show', $article->accessibilite->id) }}" class="article-tag">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    {{ $article->accessibilite->texte }}
                </a>
            @endif
            <div class="article-buttons-group">
                <a href="{{ route('articles.show', $article->id) }}" class="article-btn-detail">
                    Lire plus
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
                @if(auth()->check() && $article->user_id === auth()->id())
                    <a href="{{ route('articles.edit', $article->id) }}" class="article-btn-detail article-btn-edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Éditer
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
