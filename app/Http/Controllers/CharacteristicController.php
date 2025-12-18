<?php

namespace App\Http\Controllers;

use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CharacteristicController extends Controller
{
    public function indexRythmes(Request $request)
    {
        $rythmes = Rythme::orderBy('texte')->get();
        if ($request->wantsJson()) {
            return response()->json(['rythmes' => $rythmes]);
        }
        return view('characteristics.index', ['type' => 'rythme', 'items' => $rythmes]);
    }

    public function indexAccessibilites(Request $request)
    {
        $items = Accessibilite::orderBy('texte')->get();
        if ($request->wantsJson()) {
            return response()->json(['accessibilites' => $items]);
        }
        return view('characteristics.index', ['type' => 'accessibilite', 'items' => $items]);
    }

    public function indexConclusions(Request $request)
    {
        $items = Conclusion::orderBy('texte')->get();
        if ($request->wantsJson()) {
            return response()->json(['conclusions' => $items]);
        }
        return view('characteristics.index', ['type' => 'conclusion', 'items' => $items]);
    }

    /**
     * Retourne la liste paginée des articles associés à un rythme (publics uniquement).
     */
    public function byRythme(Request $request, Rythme $rythme)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = $perPage <= 0 ? 10 : min(50, $perPage);

        $articles = $rythme->articles()->where('en_ligne', true)->orderByDesc('created_at')->paginate($perPage)->appends($request->query());

        $items = $articles->getCollection()->map(function ($a) {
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
            'characteristic' => [
                'type' => 'rythme',
                'id' => $rythme->id,
                'texte' => $rythme->texte,
            ],
            'articles' => [
                'data' => $items,
                'meta' => [
                    'total' => $articles->total(),
                    'per_page' => $articles->perPage(),
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                ],
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json($response);
        }

        return view('characteristics.show', $response);
    }

    /**
     * Retourne la liste paginée des articles associés à une accessibilité (publics uniquement).
     */
    public function byAccessibilite(Request $request, Accessibilite $accessibilite)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = $perPage <= 0 ? 10 : min(50, $perPage);

        $articles = $accessibilite->articles()->where('en_ligne', true)->orderByDesc('created_at')->paginate($perPage)->appends($request->query());

        $items = $articles->getCollection()->map(function ($a) {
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
            'characteristic' => [
                'type' => 'accessibilite',
                'id' => $accessibilite->id,
                'texte' => $accessibilite->texte,
            ],
            'articles' => [
                'data' => $items,
                'meta' => [
                    'total' => $articles->total(),
                    'per_page' => $articles->perPage(),
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                ],
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json($response);
        }

        return view('characteristics.show', $response);
    }

    /**
     * Retourne la liste paginée des articles associés à une conclusion (publics uniquement).
     */
    public function byConclusion(Request $request, Conclusion $conclusion)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = $perPage <= 0 ? 10 : min(50, $perPage);

        $articles = $conclusion->articles()->where('en_ligne', true)->orderByDesc('created_at')->paginate($perPage)->appends($request->query());

        $items = $articles->getCollection()->map(function ($a) {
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
            'characteristic' => [
                'type' => 'conclusion',
                'id' => $conclusion->id,
                'texte' => $conclusion->texte,
            ],
            'articles' => [
                'data' => $items,
                'meta' => [
                    'total' => $articles->total(),
                    'per_page' => $articles->perPage(),
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                ],
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json($response);
        }

        return view('characteristics.show', $response);
    }
}
