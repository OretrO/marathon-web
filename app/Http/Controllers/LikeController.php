<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LikeController extends Controller
{
    /**
     * Toggle like/dislike sur un article
     * Si l'utilisateur a déjà voté avec la même nature → supprimer
     * Si l'utilisateur a votéavec une nature différente → modifier
     * Si l'utilisateur n'a pas voté → créer
     */
    public function toggle(Request $request, Article $article)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Récupérer la valeur nature (1 = like, 0 = dislike)
        $nature = (int) $request->input('nature', 0);
        if (!in_array($nature, [0, 1])) {
            return response()->json(['error' => 'Invalid nature'], 400);
        }

        // Vérifier si l'utilisateur a déjà un vote
        $existingLike = Like::where('user_id', $user->id)
            ->where('article_id', $article->id)
            ->first();

        if ($existingLike) {
            // Forcer la conversion en entier pour la comparaison
            $existingNature = (int) $existingLike->nature;

            // Même vote = supprimer
            if ($existingNature === $nature) {
                DB::table('likes')->where('article_id', $article->id)
                    ->where('user_id', $user->id)
                    ->delete();
            } else {
                // Vote différent = modifier
                DB::table('likes')->where('article_id', $article->id)
                    ->where('user_id', $user->id)
                    ->update(['nature' => $nature]);
            }
        } else {
            // Pas de vote = créer
            Like::create([
                'user_id' => $user->id,
                'article_id' => $article->id,
                'nature' => $nature,
            ]);
        }

        // Récupérer les compteurs à jour
        $likes = Like::where('article_id', $article->id)->where('nature', 1)->count();
        $dislikes = Like::where('article_id', $article->id)->where('nature', 0)->count();

        // Récupérer le vote actuel de l'utilisateur
        $userVote = Like::where('user_id', $user->id)
            ->where('article_id', $article->id)
            ->first();

        return response()->json([
            'success' => true,
            'likes' => $likes,
            'dislikes' => $dislikes,
            'userVote' => $userVote ? (int) $userVote->nature : null,
        ]);
    }
}

