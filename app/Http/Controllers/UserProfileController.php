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

            // Récupérer les notifications non lues (tous types)
            $notifications = $user->unreadNotifications()
                ->take(10)
                ->get()
                ->map(function ($n) {
                    $notifType = class_basename($n->type);

                    if ($notifType === 'NewArticlePublished') {
                        return [
                            'id' => $n->id,
                            'type' => 'article',
                            'article_id' => $n->data['article_id'],
                            'article_title' => $n->data['article_title'],
                            'article_excerpt' => $n->data['article_excerpt'],
                            'author_name' => $n->data['author_name'],
                            'message' => $n->data['author_name'] . ' a publié un nouvel article',
                            'created_at' => $n->created_at->diffForHumans(),
                        ];
                    } elseif ($notifType === 'ArticleLiked') {
                        return [
                            'id' => $n->id,
                            'type' => 'like',
                            'article_id' => $n->data['article_id'],
                            'article_title' => $n->data['article_title'],
                            'user_name' => $n->data['user_name'],
                            'message' => $n->data['message'],
                            'created_at' => $n->created_at->diffForHumans(),
                        ];
                    } elseif ($notifType === 'ArticleCommented') {
                        return [
                            'id' => $n->id,
                            'type' => 'comment',
                            'article_id' => $n->data['article_id'],
                            'article_title' => $n->data['article_title'],
                            'user_name' => $n->data['user_name'],
                            'comment_excerpt' => $n->data['comment_excerpt'],
                            'message' => $n->data['message'],
                            'created_at' => $n->created_at->diffForHumans(),
                        ];
                    }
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
            abort(403, 'Vous n\'êtes pas autorisé à modifier ce profil.');
        }

        $rules = [
            'name' => 'required|string|min:2|max:255|unique:users,name,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'avatar_url' => 'nullable|url|max:500',
        ];

        $messages = [
            'name.required' => 'Le nom est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'name.unique' => 'Ce nom est déjà utilisé.',
            'avatar.image' => 'Le fichier doit être une image.',
            'avatar.mimes' => 'L\'avatar doit être au format: jpeg, png, jpg, gif ou webp.',
            'avatar.max' => 'L\'avatar ne peut pas dépasser 2 Mo.',
            'avatar_url.url' => 'L\'URL de l\'avatar n\'est pas valide.',
            'avatar_url.max' => 'L\'URL ne peut pas dépasser 500 caractères.',
        ];

        $data = $request->validate($rules, $messages);

        // Sanitiser le nom
        $data['name'] = strip_tags(trim($data['name']));

        // Gérer l'avatar : upload ou URL
        if ($request->hasFile('avatar')) {
            // Supprimer l'ancien avatar si il existe et n'est pas une URL externe
            if ($user->avatar && !filter_var($user->avatar, FILTER_VALIDATE_URL)) {
                $oldAvatarPath = public_path(ltrim($user->avatar, '/'));
                if (file_exists($oldAvatarPath)) {
                    @unlink($oldAvatarPath);
                }
            }

            $avatar = $request->file('avatar');
            $avatarName = 'avatar_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            $avatar->storeAs('public/images', $avatarName);
            $user->avatar = '/storage/images/' . $avatarName;
        } elseif (!empty($data['avatar_url'])) {
            // Valider que l'URL est sûre
            if (filter_var($data['avatar_url'], FILTER_VALIDATE_URL)) {
                $user->avatar = $data['avatar_url'];
            }
        }

        // Mettre à jour le nom
        $user->name = $data['name'];
        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Profil mis à jour avec succès',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar_url' => $user->avatar_url,
                ],
            ]);
        }

        return redirect()->back()->with('success', 'Profil mis à jour avec succès !');
    }
}

