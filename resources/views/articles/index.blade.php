@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <div class="articles-header">
            <h1>Articles</h1>
            @auth
                <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Créer un article</a>
            @endauth
        </div>

        <!-- Formulaire de recherche -->
        <div class="search-container">
            <form action="{{ route('articles.index') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="query"
                    placeholder="Rechercher un article..."
                    value="{{ $searchQuery ?? '' }}"
                    class="search-input"
                >
                <button type="submit" class="search-button">Rechercher</button>
                @if(isset($searchQuery) && $searchQuery)
                    <a href="{{ route('articles.index') }}" class="search-reset">Réinitialiser</a>
                @endif
            </form>
        </div>

        @if(isset($searchQuery) && $searchQuery)
            <p class="search-results-info">Résultats pour : <strong>{{ $searchQuery }}</strong></p>
        @endif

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

    <style>
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        .articles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3498db;
        }

        .articles-header h1 {
            font-size: 2rem;
            color: #2c3e50;
            margin: 0;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .search-container {
            margin-bottom: 30px;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .search-button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-button:hover {
            background-color: #2980b9;
        }

        .search-reset {
            padding: 10px 15px;
            background-color: #95a5a6;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
        }

        .search-reset:hover {
            background-color: #7f8c8d;
        }

        .search-results-info {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .articles-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
    </style>
@endsection
