<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Models\Rythme;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Charger les compteurs
        $user->loadCount(['suiveurs', 'suivis']);
        
        // Charger les likes avec la relation editeur pour éviter N+1 queries
        $user->load(['likes.editeur']);

        // 2. Récupérer les articles récents (Uniquement ceux en ligne !)
        $articles = Article::where('en_ligne', true)
            ->latest()
            ->take(10)
            ->get();

        // ------------------------------------------------------
        // 3. LOGIQUE DE RECOMMANDATION (Basée sur le RYTHME)
        // ------------------------------------------------------

        // A. Trouver l'ID du rythme favori (basé sur tous mes articles, même brouillons, c'est mes goûts)
        $favoriteRythmeId = Article::where('user_id', $user->id)
            ->whereNotNull('rythme_id')
            ->select('rythme_id', DB::raw('count(*) as total'))
            ->groupBy('rythme_id')
            ->orderByDesc('total')
            ->limit(1)
            ->value('rythme_id');

        $similarUsers = [];
        $characteristicName = null;

        if ($favoriteRythmeId) {
            $rythmeObj = Rythme::find($favoriteRythmeId);
            $characteristicName = $rythmeObj ? $rythmeObj->texte : 'ce rythme';

            // B. Trouver les users...
            $similarUsers = User::where('id', '!=', $user->id)
                // ...qui ont publié au moins un article EN LIGNE avec ce rythme
                ->whereHas('articles', function ($query) use ($favoriteRythmeId) {
                    $query->where('rythme_id', $favoriteRythmeId)
                        ->where('en_ligne', true);
                })
                // ...et on compte seulement leurs articles EN LIGNE pour les classer
                ->withCount(['articles' => function ($query) use ($favoriteRythmeId) {
                    $query->where('rythme_id', $favoriteRythmeId)
                        ->where('en_ligne', true);
                }])
                ->orderByDesc('articles_count')
                ->take(3)
                ->get();
        } else {
            // Fallback : Profils populaires
            $similarUsers = User::where('id', '!=', $user->id)
                ->withCount('suiveurs')
                ->orderByDesc('suiveurs_count')
                ->take(3)
                ->get();
        }

        return view('home', compact('user', 'articles', 'similarUsers', 'characteristicName'));
    }
}