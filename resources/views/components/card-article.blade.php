<article class="card-article">
    @if($article->image)
        <div class="card-article__image">
            <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
        </div>
    @endif

    <div class="card-article__content">
        <h2 class="card-article__title">{{ $article->titre }}</h2>

        <p class="card-article__resume">
            {{ Str::limit($article->resume ?? $article->texte, 150) }}
        </p>

        <div class="card-article__meta">
            <span class="card-article__date">{{ $article->created_at->format('d/m/Y') }}</span>
            @if($article->editeur)
                <span class="card-article__author">Par {{ $article->editeur->name }}</span>
            @endif
        </div>

        <a href="{{ route('articles.show', $article->id) }}" class="card-article__link">
            Lire plus
        </a>
    </div>
</article>

