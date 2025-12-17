<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index(Request $request)
    {
        // Afficher les 10 articles les plus vus en ligne
        $articles = Article::where('en_ligne', true)
            ->orderByDesc('nb_vues')
            ->limit(10)
            ->get();

        return view('accueil', [
            'articles' => $articles,
        ]);
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);
        
        // Incrémenter le nombre de vues
        $article->increment('nb_vues');

        return view('article.detail', [
            'article' => $article,
        ]);
    }
}

