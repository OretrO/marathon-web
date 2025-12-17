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

        // 2. Récupérer les articles récents
        $articles = Article::latest()->take(10)->get();

        // ------------------------------------------------------
        // 3. LOGIQUE DE RECOMMANDATION (Basée sur le RYTHME)
        // ------------------------------------------------------

        // A. Trouver l'ID du rythme le plus utilisé par cet utilisateur
        // On suppose que ta table 'articles' a une colonne 'rythme_id'
        $favoriteRythmeId = Article::where('user_id', $user->id)
            ->whereNotNull('rythme_id') // On ignore les articles sans rythme
            ->select('rythme_id', DB::raw('count(*) as total'))
            ->groupBy('rythme_id')
            ->orderByDesc('total')
            ->limit(1)
            ->value('rythme_id');

        $similarUsers = [];
        $characteristicName = null;

        if ($favoriteRythmeId) {
            // B. Récupérer le nom du rythme
            $rythmeObj = Rythme::find($favoriteRythmeId);
            $characteristicName = $rythmeObj ? $rythmeObj->texte : 'ce rythme';

            // C. Trouver les users qui écrivent avec ce même rythme
            $similarUsers = User::where('id', '!=', $user->id)
                ->whereHas('articles', function ($query) use ($favoriteRythmeId) {
                    $query->where('rythme_id', $favoriteRythmeId);
                })
                ->withCount(['articles' => function ($query) use ($favoriteRythmeId) {
                    // On compte combien d'articles ils ont avec ce rythme précis
                    $query->where('rythme_id', $favoriteRythmeId);
                }])
                ->orderByDesc('articles_count') // Les "experts" de ce rythme en premier
                ->take(3)
                ->get();
        } else {
            // D. Fallback : Si l'user n'a pas encore écrit d'article avec un rythme
            $similarUsers = User::where('id', '!=', $user->id)
                ->withCount('suiveurs')
                ->orderByDesc('suiveurs_count')
                ->take(3)
                ->get();
        }

        // 4. On envoie tout à la vue
        return view('home', compact('user', 'articles', 'similarUsers', 'characteristicName'));
    }
}