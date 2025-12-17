<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserProfileController extends Controller
{
    /**
     * Affiche les informations publiques d'un utilisateur et ses articles.
     * Les brouillons (en_ligne = false) ne sont retournés que si le visiteur est le propriétaire.
     */
    public function show(Request $request, User $user)
    {
        $authId = auth()->id();
        $isOwner = $authId !== null && $authId === $user->id;

        $followersCount = $user->suiveurs()->count();
        $followingCount = $user->suivis()->count();

        $articlesQuery = $user->mesArticles()->where('en_ligne', true)->orderByDesc('created_at');

        $perPage = (int) $request->query('per_page', 10);
        $perPage = $perPage <= 0 ? 10 : min(50, $perPage);

        $articles = $articlesQuery->paginate($perPage)->appends($request->query());

        $publishedItems = $articles->getCollection()->map(function ($a) {
            return [
                'id' => $a->id,
                'title' => $a->titre,
                'excerpt' => $a->resume,
                'status' => $a->en_ligne ? 'published' : 'draft',
                'published_at' => $a->en_ligne ? optional($a->created_at)->toISOString() : null,
                'slug' => property_exists($a, 'slug') && $a->slug ? $a->slug : Str::slug($a->titre),
            ];
        })->toArray();

        $response = [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'avatar_url' => $user->avatar_url,
                'avatar_raw' => $user->getAttribute('avatar') ?? '',
                'followers_count' => $followersCount,
                'following_count' => $followingCount,
            ],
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

        // Si le visiteur est le propriétaire, ajouter les brouillons et les articles aimés et la liste des suivis
        if ($isOwner) {
            $drafts = $user->mesArticles()->where('en_ligne', false)->orderByDesc('created_at')->get()->map(function ($a) {
                return [
                    'id' => $a->id,
                    'title' => $a->titre,
                    'excerpt' => $a->resume,
                    'status' => 'draft',
                    'published_at' => null,
                    'slug' => property_exists($a, 'slug') && $a->slug ? $a->slug : Str::slug($a->titre),
                ];
            })->toArray();

            // articles aimés (likes) — relation 'likes' sur User
            $liked = $user->likes()->where('en_ligne', true)->orderByDesc('created_at')->get()->map(function ($a) {
                return [
                    'id' => $a->id,
                    'title' => $a->titre,
                    'excerpt' => $a->resume,
                    'published_at' => optional($a->created_at)->toISOString(),
                    'slug' => property_exists($a, 'slug') && $a->slug ? $a->slug : Str::slug($a->titre),
                ];
            })->toArray();

            // Liste des suivis (people this user follows)
            $followingList = $user->suivis()->get()->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'avatar_url' => $u->avatar_url,
                ];
            })->toArray();

            $response['drafts'] = $drafts;
            $response['liked_articles'] = $liked;
            $response['following'] = $followingList;
        } else {
            // Si ce n'est pas le propriétaire, on fournit une liste réduite des personnes suivies (sans données sensibles)
            $response['following_count'] = $followingCount; // déjà présent mais on répète pour clarté
        }

        // Retour JSON pour les requêtes API, sinon afficher la vue blade simple (sans CSS)
        if ($request->wantsJson()) {
            return response()->json($response);
        }

        return view('users.profile', $response);
    }

    /**
     * Met à jour le profil de l'utilisateur (nom, avatar).
     * Accessible uniquement au propriétaire.
     */
    public function update(Request $request, User $user)
    {
        if (! auth()->check() || auth()->id() !== $user->id) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Forbidden'], 403)
                : response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'string', 'max:1024'], // on accepte une URL ou un chemin
        ]);

        $user->fill($data);
        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Profile updated',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar_url' => $user->avatar_url,
                ],
            ]);
        }

        return redirect()->back()->with('status', 'Profile updated');
    }
}
