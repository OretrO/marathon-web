<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $searchQuery = $request->input('query');

        // Construction de la requête de base
        $articlesQuery = Article::query();

        // Filtrer les articles actifs OU ceux de l'utilisateur connecté
        $articlesQuery->where(function($query) {
            $query->where('en_ligne', 1); // Articles actifs

            // Si l'utilisateur est connecté, inclure aussi ses propres articles
            if (auth()->check()) {
                $query->orWhere('user_id', auth()->id());
            }
        });

        // Si une recherche est effectuée, ajouter les filtres de recherche
        if ($searchQuery) {
            $articlesQuery->where(function($query) use ($searchQuery) {
                $query->where('titre', 'like', '%' . $searchQuery . '%')
                      ->orWhere('resume', 'like', '%' . $searchQuery . '%')
                      ->orWhere('texte', 'like', '%' . $searchQuery . '%');
            });
        }

        // Récupérer les articles triés par date de création (les plus récents en premier)
        $articles = $articlesQuery->orderBy('created_at', 'desc')->get();

        return view('articles.index', compact('articles', 'searchQuery'));
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);

        // Vérifier si l'article peut être vu
        // Soit l'article est en ligne, soit c'est l'article de l'utilisateur connecté
        if (!$article->en_ligne && (!auth()->check() || $article->user_id !== auth()->id())) {
            abort(403, 'Vous n\'avez pas accès à cet article.');
        }

        return view('articles.show', compact('article'));
    }
}
