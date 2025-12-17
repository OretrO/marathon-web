@extends('components.layout.app')

@section('contenu')
    <div class="my-articles-container">
        <div class="my-articles-header">
            <h1>Mes articles</h1>
            <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Créer un article</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($articles->isEmpty())
            <div class="no-articles">
                <p>Vous n'avez pas encore créé d'articles.</p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary">Créer votre premier article</a>
            </div>
        @else
            <div class="articles-grid">
                @foreach ($articles as $article)
                    <div class="article-card">
                        @if ($article->image)
                            <div class="article-card-image">
                                <img src="{{ $article->image }}" alt="{{ $article->titre }}" />
                            </div>
                        @endif
                        <div class="article-card-content">
                            <h3>{{ $article->titre }}</h3>
                            <p class="article-resume">{{ Str::limit($article->resume, 100) }}</p>
                            <div class="article-meta">
                                <span class="status @if($article->en_ligne) published @else draft @endif">
                                    {{ $article->en_ligne ? 'Publié' : 'Brouillon' }}
                                </span>
                                <span class="views">{{ $article->nb_vues }} vues</span>
                            </div>
                            <div class="article-actions">
                                <a href="{{ route('articles.show', $article->id) }}" class="btn btn-small btn-primary">Voir</a>
                                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-small btn-secondary">Éditer</a>
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .my-articles-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        .my-articles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3498db;
        }

        .my-articles-header h1 {
            font-size: 2rem;
            color: #2c3e50;
            margin: 0;
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .no-articles {
            text-align: center;
            padding: 40px 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .no-articles p {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .article-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .article-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .article-card-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .article-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-card-content {
            padding: 15px;
        }

        .article-card-content h3 {
            font-size: 1.1rem;
            margin: 0 0 10px 0;
            color: #2c3e50;
        }

        .article-resume {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .article-meta {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }

        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
        }

        .status.published {
            background-color: #d4edda;
            color: #155724;
        }

        .status.draft {
            background-color: #fff3cd;
            color: #856404;
        }

        .views {
            color: #6c757d;
        }

        .article-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
    </style>
@endsection

