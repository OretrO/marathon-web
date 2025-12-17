<div class="article-card">
    <div class="article-card-image">
        @if($article->image)
            <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" />
        @else
            <div class="article-card-image-placeholder">Image non disponible</div>
        @endif

        @if($article->rythme)
            <span class="article-badge">{{ $article->rythme->texte ?? 'Rythme' }}</span>
        @endif

        @if(auth()->check() && $article->user_id === auth()->id() && !$article->en_ligne)
            <span class="article-badge-draft">✎ Brouillon</span>
        @endif
    </div>

    <div class="article-card-content">
        <h3 class="article-card-title">{{ $article->titre }}</h3>

        <p class="article-card-resume">{{ \Illuminate\Support\Str::limit($article->resume, 100) }}</p>

        <div class="article-card-meta">
            <div class="article-meta-item">
                <span class="article-meta-label">Auteur:</span>
                <span class="article-meta-value">{{ $article->editeur->name ?? 'Anonyme' }}</span>
            </div>
            <div class="article-meta-item">
                <span class="article-meta-label">Vues:</span>
                <span class="article-meta-value">{{ $article->nb_vues }}</span>
            </div>
        </div>

        <div class="article-card-footer">
            @if($article->rythme)
                <a href="{{ route('rythmes.show', $article->rythme->id) }}">Rythme: {{ $article->rythme->texte }}</a>
            @endif
            @if($article->accessibilite)
                <a href="{{ route('accessibilites.show', $article->accessibilite->id) }}">Accessibilité: {{ $article->accessibilite->texte }}</a>
            @endif
            <a href="{{ route('articles.show', $article->id) }}" class="article-btn-detail">
                Lire plus
            </a>
        </div>
    </div>
</div>
