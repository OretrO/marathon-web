<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index(Request $request)
    {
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

        // Vérifier si l'article peut être vu
        // Soit l'article est en ligne, soit c'est l'article de l'utilisateur connecté
        if (!$article->en_ligne && (!auth()->check() || $article->user_id !== auth()->id())) {
            abort(403, 'Vous n avez pas accès à cet article.');
        }

        $article->increment('nb_vues');

        return view('article.detail', [
            'article' => $article,
        ]);
    }
}
