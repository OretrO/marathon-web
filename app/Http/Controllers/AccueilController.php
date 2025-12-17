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
        $article->increment('nb_vues');

        return view('article.detail', [
            'article' => $article,
        ]);
    }
}
