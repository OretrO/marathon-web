<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $searchQuery = $request->input('query');

        // Construction de la requête de base
        $articlesQuery = Article::query();

        // Filtrer les articles actifs OU ceux de l'utilisateur connecté
        $articlesQuery->where(function($query) {
            $query->where('en_ligne', 1); // Articles actifs

            // Si l'utilisateur est connecté, inclure aussi ses propres articles
            if (auth()->check()) {
                $query->orWhere('user_id', auth()->id());
            }
        });

        // Si une recherche est effectuée, ajouter les filtres de recherche
        if ($searchQuery) {
            $articlesQuery->where(function($query) use ($searchQuery) {
                $query->where('titre', 'like', '%' . $searchQuery . '%')
                      ->orWhere('resume', 'like', '%' . $searchQuery . '%')
                      ->orWhere('texte', 'like', '%' . $searchQuery . '%');
            });
        }

        // Récupérer les articles triés par date de création (les plus récents en premier)
        $articles = $articlesQuery->orderBy('created_at', 'desc')->get();

        return view('articles.index', compact('articles', 'searchQuery'));
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);
        // verif si article est en ligne ou si il appartient a l'utilisateur
        if (!$article->en_ligne && (!auth()->check() || $article->user_id !== auth()->id())) {
            abort(403, 'Vous n\'avez pas accès à cet article.');
        }

        return view('articles.show', compact('article'));
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        if (! auth()->check() || auth()->id() !== $article->user_id) {
            abort(403);
        }

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        if (! auth()->check() || auth()->id() !== $article->user_id) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['required', 'string'],
            'texte' => ['required', 'string'],
            'en_ligne' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'image', 'max:5120'], // max 5MB
            'media' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/mp3,audio/*', 'max:10240'], // max 10MB
            'image_url' => ['nullable', 'url'],
            'media_url' => ['nullable', 'url'],
        ]);

        // Gérer l'image : upload ou URL
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/images');
            // store returns storage path like public/images/xxx
            $data['image'] = '/storage/' . substr($path, strlen('public/'));
        } elseif (!empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        }

        // Gérer le media : upload ou URL
        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('public/media');
            $data['media'] = '/storage/' . substr($path, strlen('public/'));
        } elseif (!empty($data['media_url'])) {
            $data['media'] = $data['media_url'];
        }

        // Assurer que en_ligne est renseigné (checkbox non cochée n'est pas present)
        $data['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        $article->update($data);

        return redirect()->route('articles.show', $article->id)->with('status', 'Article mis à jour');
    }
}
