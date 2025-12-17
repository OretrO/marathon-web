<?php

namespace App\Http\Controllers;

use App\Models\Rythme;
use App\Models\Accessibilite;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CharacteristicController extends Controller
{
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

        return response()->json([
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
        ]);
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

        return response()->json([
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
        ]);
    }
}

