@extends('components.layout.app')

@section('contenu')
    @include('components.welcome')

    <div class="accueil-container-full">
        <!-- Liste des articles -->
        <div class="articles-section">
            <h2>Les 10 articles les plus vus</h2>

            @if($articles->count() > 0)
                <div class="articles-grid">
                    @foreach($articles as $article)
                        @include('components.card-article', ['article' => $article])
                    @endforeach
                </div>
            @else
                <div class="no-articles">
                    <p>Aucun article trouve.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

