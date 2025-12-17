<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    public function show(Request $request, User $user)
    {
        $authId = auth()->id();
        $isOwner = $authId !== null && $authId === $user->id;

        $isFollowedByMe = auth()->check()
            ? $user->suiveurs()->where('suiveur_id', $authId)->exists()
            : false;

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
                'status' => 'published',
                'published_at' => optional($a->created_at)->toISOString(),
                'slug' => $a->slug ?? Str::slug($a->titre),
                'image' => $a->image ?? null, // Ajout utile pour l'affichage
            ];
        })->toArray();

        $likedArticles = $user->likes()->where('en_ligne', true)->orderByDesc('created_at')->take(6)->get()->map(function ($a) {
            return [
                'id' => $a->id,
                'title' => $a->titre,
                'excerpt' => $a->resume, // Court extrait
                'slug' => $a->slug ?? Str::slug($a->titre),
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

        $isFollowing = false;
        if ($authId) {
            $isFollowing = auth()->user()->suivis()->where('suivi_id', $user->id)->exists();
        }
        $response['is_following'] = $isFollowing;


        // Si le visiteur est le propriétaire, ajouter les brouillons et les articles aimés et la liste des suivis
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

            // Récupérer les notifications non lues sur les nouveaux articles
            $notifications = $user->unreadNotifications()
                ->where('type', 'App\Notifications\NewArticlePublished')
                ->take(10)
                ->get()
                ->map(function ($n) {
                    return [
                        'id' => $n->id,
                        'article_id' => $n->data['article_id'],
                        'article_title' => $n->data['article_title'],
                        'article_excerpt' => $n->data['article_excerpt'],
                        'author_name' => $n->data['author_name'],
                        'created_at' => $n->created_at->diffForHumans(),
                    ];
                });

            $response['notifications'] = $notifications;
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
                : redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à modifier ce profil.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'file', 'image', 'max:5120'], // max 5MB pour upload
            'avatar_url' => ['nullable', 'url', 'max:1024'], // URL si pas d'upload
        ]);

        // Gérer l'avatar : upload ou URL
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('public/images');
            // store returns storage path like public/images/xxx
            $avatarPath = '/storage/' . substr($path, strlen('public/'));
            $user->avatar = $avatarPath;
        } elseif (!empty($data['avatar_url'])) {
            $user->avatar = $data['avatar_url'];
        }

        // Mettre à jour le nom
        $user->name = $data['name'];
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
        return redirect()->back()->with('status', 'Profil mis à jour');
    }
}

