@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <article class="article-detail">
            <h1>{{ $article->titre }}</h1>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(auth()->check() && $article->user_id === auth()->id())
                <div class="article-status-control">
                    <div>
                        <span>Statut:</span>
                        @if($article->en_ligne)
                            <span class="badge badge-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Publié
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                Brouillon
                            </span>
                        @endif
                    </div>

                    <form action="{{ route('articles.toggleStatus', $article->id) }}" method="POST">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PATCH')
                        <button type="submit" class="btn btn-toggle">
                            @if($article->en_ligne)
                                Désactiver
                            @else
                                Activer
                            @endif
                        </button>
                    </form>

                    @if(!$article->en_ligne)
                        <p class="info-message">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: middle; color: var(--blues-bright);">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            Cet article est en mode brouillon. Seul vous pouvez le voir.
                        </p>
                    @endif
                </div>
            @endif


            <div class="article-meta">
                <span>Publié le {{ $article->created_at->format('d/m/Y') }}</span>
                @if($article->editeur)
                    <span>Par <a href="{{ route('users.show', $article->editeur->id) }}" style="color: inherit; text-decoration: none; font-weight: 600; transition: color 0.2s ease;" onmouseover="this.style.color='var(--accent-orange)'" onmouseout="this.style.color='inherit'">{{ $article->editeur->name }}</a></span>
                @endif
            </div>

            @if($article->image)
                <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="max-width: 300px; height: auto;">
            @endif

            @if($article->media)
                <div class="article-media" style="margin: 20px 0;">
                    <h3>Écouter l'audio</h3>
                    <div class="article-audio-player" style="margin-top: 15px;">
                        <audio id="audio-article-{{ $article->id }}" preload="metadata">
                            <source src="{{ asset($article->media) }}" type="audio/mpeg">
                        </audio>
                        <button class="audio-play-btn" onclick="toggleAudio('article-{{ $article->id }}')">
                            <svg class="play-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <polygon points="5 3 19 12 5 21 5 3"></polygon>
                            </svg>
                            <svg class="pause-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="display: none;">
                                <rect x="6" y="4" width="4" height="16"></rect>
                                <rect x="14" y="4" width="4" height="16"></rect>
                            </svg>
                        </button>
                        <div class="audio-progress-container">
                            <div class="audio-progress-bar" id="progress-article-{{ $article->id }}">
                                <div class="audio-progress-fill" id="progress-fill-article-{{ $article->id }}"></div>
                            </div>
                            <div class="audio-time">
                                <span id="current-time-article-{{ $article->id }}">0:00</span>
                                <span class="audio-time-separator"> - </span>
                                <span id="duration-article-{{ $article->id }}">0:00</span>
                            </div>
                        </div>
                        <button class="audio-volume-btn" onclick="toggleMute('article-{{ $article->id }}')">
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
                </div>
            @endif

            <div class="article-content">
                <div class="article-content markdown-body">
                    {!! nl2br(e($article->texte)) !!}
                </div>
            </div>

            <!-- Section des likes/dislikes -->
            <div class="article-likes">
                @php
                    $likes = App\Models\Like::where('article_id', $article->id)->where('nature', 1)->count();
                    $dislikes = App\Models\Like::where('article_id', $article->id)->where('nature', 0)->count();
                    $userVote = null;

                    if (auth()->check()) {
                        $vote = App\Models\Like::where('user_id', auth()->id())
                            ->where('article_id', $article->id)
                            ->first();
                        if ($vote) {
                            $userVote = (int)$vote->nature;
                        }
                    }
                @endphp

                <div class="likes-container">
                    @auth
                        <button type="button"
                                class="vote-btn like-btn @if($userVote === 1) active @endif"
                                data-article-id="{{ $article->id }}"
                                data-nature="1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
                            </svg>
                            <span class="like-counter">{{ $likes }}</span>
                        </button>

                        <button type="button"
                                class="vote-btn dislike-btn @if($userVote === 0) active @endif"
                                data-article-id="{{ $article->id }}"
                                data-nature="0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"></path>
                            </svg>
                            <span class="dislike-counter">{{ $dislikes }}</span>
                        </button>
                    @else
                        <div class="votes-display">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
                                </svg>
                                {{ $likes }}
                            </span>
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"></path>
                                </svg>
                                {{ $dislikes }}
                            </span>
                            <p><a href="{{ route('login') }}">Connectez-vous</a> pour voter</p>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Section des commentaires -->
            <div class="article-comments">
                <h2>Commentaires ({{ $article->avis->count() }})</h2>

                <!-- Formulaire d'ajout de commentaire -->
                @auth
                    <div class="comment-form-container">
                        <h3>Ajouter un commentaire</h3>
                        <form action="{{ route('articles.storeComment', $article->id) }}" method="POST" class="comment-form">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="form-group">
                                <textarea
                                    name="contenu"
                                    id="contenu"
                                    rows="4"
                                    placeholder="Écrivez votre commentaire ici..."
                                    required
                                    class="form-control @error('contenu') is-invalid @enderror"
                                >{{ old('contenu') }}</textarea>

                                @error('contenu')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Publier le commentaire</button>
                        </form>
                    </div>
                @else
                    <div class="comment-login-message">
                        <p>Vous devez être <a href="{{ route('login') }}">connecté</a> pour laisser un commentaire.</p>
                    </div>
                @endauth

                @if($article->avis->count() > 0)
                    <div class="comments-list">
                        @foreach($article->avis as $avis)
                            <div class="comment-item">
                                <div class="comment-header">
                                    <div class="comment-author">
                                        <strong>{{ $avis->user->name }}</strong>
                                    </div>
                                    <div class="comment-date">
                                        {{ $avis->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="comment-content">
                                    {{ $avis->contenu }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-comments">Aucun commentaire pour le moment. Soyez le premier à commenter !</p>
                @endif
            </div>

            <div class="article-actions">
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Retour aux articles</a>
            </div>
        </article>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Récupérer tous les boutons de vote
            const voteBtns = document.querySelectorAll('.vote-btn');

            voteBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const articleId = this.dataset.articleId;
                    const nature = this.dataset.nature;

                console.log('Clic sur bouton:', { articleId, nature });

                const url = "{{ route('articles.like', ['article' => '__ARTICLE_ID__']) }}".replace('__ARTICLE_ID__', articleId);

                fetch(url, {
                    method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ nature: parseInt(nature) })
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log('Réponse du serveur:', data);

                        if (data.success) {
                            // Mettre à jour les compteurs
                            const likeCounter = document.querySelector('.like-counter');
                            const dislikeCounter = document.querySelector('.dislike-counter');

                            if (likeCounter) likeCounter.textContent = data.likes;
                            if (dislikeCounter) dislikeCounter.textContent = data.dislikes;

                            console.log('Compteurs mis à jour:', { likes: data.likes, dislikes: data.dislikes, userVote: data.userVote });

                            // Mettre à jour les états des boutons
                            voteBtns.forEach(b => {
                                b.classList.remove('active');
                                // Si le userVote n'est pas null ET que le nature du bouton correspond
                                if (data.userVote !== null && parseInt(b.dataset.nature) === data.userVote) {
                                    b.classList.add('active');
                                }
                            });

                            console.log('Boutons mis à jour, userVote =', data.userVote);
                        } else {
                            console.error('Erreur dans la réponse:', data);
                        }
                    })
                    .catch(err => console.error('Erreur fetch:', err));
                });
            });
        });
    </script>
@endsection
