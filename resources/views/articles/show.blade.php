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
                            <span class="badge badge-success">✓ Publié</span>
                        @else
                            <span class="badge badge-warning">✎ Brouillon</span>
                        @endif
                    </div>

                    <form action="{{ route('articles.toggleStatus', $article->id) }}" method="POST">
                        @csrf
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
                            ℹ️ Cet article est en mode brouillon. Seul vous pouvez le voir.
                        </p>
                    @endif
                </div>
            @endif


            <div class="article-meta">
                <span>Publié le {{ $article->created_at->format('d/m/Y') }}</span>
                @if($article->editeur)
                    <span>Par {{ $article->editeur->name }}</span>
                @endif
            </div>

            @if($article->image)
                <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="max-width: 300px; height: auto;">
            @endif

            @if($article->media)
                <div class="article-media" style="margin: 20px 0;">
                    <h3>Écouter l'audio</h3>
                    <audio controls style="width: 100%; max-width: 500px;">
                        <source src="{{ $article->media }}" type="audio/mpeg">
                        <source src="{{ $article->media }}" type="audio/mp3">
                        Votre navigateur ne supporte pas la lecture audio.
                    </audio>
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
                            👍 <span class="like-counter">{{ $likes }}</span>
                        </button>

                        <button type="button"
                                class="vote-btn dislike-btn @if($userVote === 0) active @endif"
                                data-article-id="{{ $article->id }}"
                                data-nature="0">
                            👎 <span class="dislike-counter">{{ $dislikes }}</span>
                        </button>
                    @else
                        <div class="votes-display">
                            <span>👍 {{ $likes }}</span>
                            <span>👎 {{ $dislikes }}</span>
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
                            @csrf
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
