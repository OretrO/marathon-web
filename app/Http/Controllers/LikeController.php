<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Like;
use App\Models\User;
use App\Notifications\ArticleLiked;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LikeController extends Controller
{
    /**
     * Toggle like/dislike sur un article
     * Si l'utilisateur a déjà voté avec la même nature → supprimer
     * Si l'utilisateur a voté avec une nature différente → modifier
     * Si l'utilisateur n'a pas voté → créer
     */
    public function toggle(Request $request, Article $article)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Vous devez être connecté pour voter.'], 401);
        }

        // Vérifier que l'article est publié
        if (!$article->en_ligne) {
            return response()->json(['error' => 'Vous ne pouvez pas voter sur un article non publié.'], 403);
        }

        // Valider la nature du vote
        $validated = $request->validate([
            'nature' => 'required|integer|in:0,1',
        ], [
            'nature.required' => 'Le type de vote est obligatoire.',
            'nature.integer' => 'Le type de vote doit être un nombre.',
            'nature.in' => 'Le type de vote doit être 0 (dislike) ou 1 (like).',
        ]);

        $nature = (int) $validated['nature'];

        // Vérifier si l'utilisateur a déjà un vote
        $existingLike = Like::where('user_id', $user->id)
            ->where('article_id', $article->id)
            ->first();

        if ($existingLike) {
            // Forcer la conversion en entier pour la comparaison
            $existingNature = (int) $existingLike->nature;

            // Même vote = supprimer
            if ($existingNature === $nature) {
                // Utiliser une requête directe car la table pivot n'a pas de clé primaire
                DB::table('likes')
                    ->where('user_id', $user->id)
                    ->where('article_id', $article->id)
                    ->delete();
            } else {
                // Vote différent = modifier avec une requête directe
                DB::table('likes')
                    ->where('user_id', $user->id)
                    ->where('article_id', $article->id)
                    ->update(['nature' => $nature]);
            }
        } else {
            // Pas de vote = créer
            DB::table('likes')->insert([
                'user_id' => $user->id,
                'article_id' => $article->id,
                'nature' => $nature,
            ]);

            // Envoyer une notification à l'auteur si ce n'est pas lui qui like
            if ($article->user_id !== $user->id) {
                $article->editeur->notify(new ArticleLiked($article, $user));
            }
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

