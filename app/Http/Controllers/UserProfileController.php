<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; // Ajout nécessaire

class UserProfileController extends Controller
{
    public function show(Request $request, User $user)
    {
        $authId = auth()->id();
        $isOwner = $authId !== null && $authId === $user->id;

        // 1. On vérifie si le visiteur suit déjà ce profil (pour le bouton)
        $isFollowedByMe = auth()->check()
            ? $user->suiveurs()->where('suiveur_id', $authId)->exists()
            : false;

        $followersCount = $user->suiveurs()->count();
        $followingCount = $user->suivis()->count();

        // 2. Chargement des Préférences (Rythmes et Ambiances)
        // On suppose que les relations 'rythmes' et 'ambiances' existent dans le modèle User
        $rythmes = $user->rythmes->map(fn($t) => ['id' => $t->id, 'nom' => $t->nom])->toArray();
        $ambiances = $user->ambiances->map(fn($t) => ['id' => $t->id, 'nom' => $t->nom])->toArray();

        // Articles publiés (votre code existant)
        $articlesQuery = $user->mesArticles()->where('en_ligne', true)->orderByDesc('created_at');
        $perPage = (int) $request->query('per_page', 10);
        $perPage = $perPage <= 0 ? 10 : min(50, $perPage);
        $articles = $articlesQuery->paginate($perPage)->appends($request->query());

        $publishedItems = $articles->getCollection()->map(function ($a) {
            return [
                'id' => $a->id,
                'title' => $a->titre,
                'excerpt' => $a->resume,
                'status' => 'published',
                'published_at' => optional($a->created_at)->toISOString(),
                'slug' => $a->slug ?? Str::slug($a->titre),
                'image' => $a->image ?? null, // Ajout utile pour l'affichage
            ];
        })->toArray();

        // 3. Articles Aimés (Déplacé ici pour être visible par tout le monde, pas juste le propriétaire)
        $likedArticles = $user->likes()->where('en_ligne', true)->orderByDesc('created_at')->take(6)->get()->map(function ($a) {
            return [
                'id' => $a->id,
                'title' => $a->titre,
                'excerpt' => $a->resume, // Court extrait
                'slug' => $a->slug ?? Str::slug($a->titre),
            ];
        })->toArray();

        // Construction de la réponse
        $response = [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'avatar_url' => $user->avatar ?? null,
                'followers_count' => $followersCount,
                'following_count' => $followingCount,
                'is_followed_by_me' => $isFollowedByMe, // Important pour le bouton UI
            ],
            'preferences' => [
                'rythmes' => $rythmes,
                'ambiances' => $ambiances,
            ],
            'liked_articles' => $likedArticles, // Disponible pour tous maintenant
            'articles' => [
                'data' => $publishedItems,
                'meta' => [
                    'total' => $articles->total(),
                    'per_page' => $articles->perPage(),
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                ],
            ],
        ];

        // Si propriétaire : ajout des brouillons et liste détaillée des suivis
        if ($isOwner) {
            $drafts = $user->mesArticles()->where('en_ligne', false)->orderByDesc('created_at')->get()->map(function ($a) {
                return [
                    'id' => $a->id,
                    'title' => $a->titre,
                    'excerpt' => $a->resume,
                    'status' => 'draft',
                ];
            })->toArray();

            $followingList = $user->suivis()->get()->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'avatar_url' => $u->avatar ?? null,
                ];
            })->toArray();

            $response['drafts'] = $drafts;
            $response['following_list'] = $followingList;
        }

        if ($request->wantsJson()) {
            return response()->json($response);
        }

        return view('users.profile', $response);
    }

    public function suivre(Request $request, User $user)
    {
        $currentUser = Auth::user();

        if ($currentUser->id === $user->id) {
            $message = "Vous ne pouvez pas vous suivre vous-même.";
            return $request->wantsJson()
                ? response()->json(['message' => $message], 400)
                : back()->with('error', $message);
        }

        // Action de toggle (ajoute ou supprime)
        $changes = $currentUser->suivis()->toggle($user->id);

        $isFollowing = count($changes['attached']) > 0;
        $message = $isFollowing ? "Vous suivez maintenant {$user->name}" : "Vous ne suivez plus {$user->name}";

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'is_following' => $isFollowing,
                'new_followers_count' => $user->suiveurs()->count()
            ]);
        }

        return back()->with('status', $message);
    }

    public function update(Request $request, User $user)
    {
        if (! auth()->check() || auth()->id() !== $user->id) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Forbidden'], 403)
                : response()->json(['message' => 'Forbidden'], 403); // Redirection standard possible ici
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'string', 'max:1024'],
        ]);

        $user->fill($data);
        $user->save();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Updated', 'user' => $user]);
        }
        return redirect()->back()->with('status', 'Profil mis à jour');
    }
}