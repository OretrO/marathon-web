@extends('layout.app')

@section('contenu')
    <div class="container">
        <h1>Articles</h1>

        @if($articles->count() > 0)
            <div class="articles-list">
                @foreach($articles as $article)
                    <article class="article-item">
                        @if($article->image)
                            <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="max-width: 300px; height: auto;">
                        @endif
                        <h2>{{ $article->titre }}</h2>
                        <p>{{ Str::limit($article->resume ?? $article->texte, 150) }}</p>
                        <a href="{{ route('articles.show', $article->id) }}">Lire plus</a>
                    </article>
                @endforeach
            </div>
        @else
            <p>Aucun article disponible.</p>
        @endif
    </div>
@endsection
