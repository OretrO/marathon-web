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
                    <x-markdown>
                        {!! $article->texte !!}
                    </x-markdown>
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
@endsection
