@extends('components.layout.app')

@section('contenu')
    <div class="article-detail-container">
        <div class="article-detail-header">
            <h1 class="article-detail-title">{{ $article->titre }}</h1>
            <div class="article-detail-meta">
                <div class="meta-item">
                    <span class="meta-label">Auteur:</span>
                    <span class="meta-value">{{ $article->editeur->name ?? 'Anonyme' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Publié:</span>
                    <span class="meta-value">{{ $article->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Rythme:</span>
                    <span class="meta-value">{{ $article->rythme->libelle ?? 'N/A' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Accessibilité:</span>
                    <span class="meta-value">{{ $article->accessibilite->libelle ?? 'N/A' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Vues:</span>
                    <span class="meta-value">{{ $article->nb_vues }}</span>
                </div>
            </div>
        </div>

        @if($article->image)
            <div class="article-detail-image">
                <img src="{{ $article->image }}" alt="{{ $article->titre }}"/>
            </div>
        @endif

        <div class="article-detail-content">
            <div class="article-resume">
                <h2>Résumé</h2>
                <p>{{ $article->resume }}</p>
            </div>

            <div class="article-body">
                <h2>Contenu</h2>
                <div class="article-text">
                    {!! $article->texte !!}
                </div>
            </div>

            @if($article->media)
                <div class="article-media">
                    <h2>Média</h2>
                    <audio controls>
                        <source src="{{ $article->media }}" type="audio/mpeg">
                        Votre navigateur ne supporte pas l'élément audio.
                    </audio>
                </div>
            @endif
        </div>

        <div class="article-detail-footer">
            <a href="{{ route('accueil') }}" class="btn-back">Retour aux articles</a>
        </div>
    </div>
@endsection

