@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <h1>Articles</h1>

        @if($articles->count() > 0)
            <div class="articles-list">
                @foreach($articles as $article)
                    @include('components.card-article', ['article' => $article])
                @endforeach
            </div>
        @else
            <p>Aucun article disponible.</p>
        @endif
    </div>
@endsection
