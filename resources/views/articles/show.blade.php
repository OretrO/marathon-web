@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <article class="article-detail">
            <h1>{{ $article->titre }}</h1>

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

            <div class="article-actions">
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Retour aux articles</a>
            </div>
        </article>
    </div>
@endsection
