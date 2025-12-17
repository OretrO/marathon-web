<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use Illuminate\Http\Request;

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

    public function create()
    {
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.create', compact('rythmes', 'accessibilites', 'conclusions'));
    }

    public function store(Request $request)
    {
        // Récupérer l'action
        $action = $request->input('action', 'publish');
        $en_ligne = ($action === 'publish') ? 1 : 0;

        // Validation différente selon si c'est une publication ou un brouillon
        if ($en_ligne) {
            // Pour la publication, tous les champs sont obligatoires
            $validated = $request->validate([
                'titre' => 'required|string|max:255',
                'resume' => 'required|string',
                'texte' => 'required|string',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'media' => 'required|mimes:mp3,wav,ogg|max:20480',
                'rythme_id' => 'required|exists:rythmes,id',
                'accessibilite_id' => 'required|exists:accessibilites,id',
                'conclusion_id' => 'required|exists:conclusions,id',
            ]);
        } else {
            // Pour le brouillon, les champs sont optionnels
            $validated = $request->validate([
                'titre' => 'nullable|string|max:255',
                'resume' => 'nullable|string',
                'texte' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'media' => 'nullable|mimes:mp3,wav,ogg|max:20480',
                'rythme_id' => 'nullable|exists:rythmes,id',
                'accessibilite_id' => 'nullable|exists:accessibilites,id',
                'conclusion_id' => 'nullable|exists:conclusions,id',
            ]);
        }

        // Uploader l'image si elle existe
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles/images', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        }

        // Uploader le média si elle existe
        if ($request->hasFile('media')) {
            $mediaPath = $request->file('media')->store('articles/media', 'public');
            $validated['media'] = '/storage/' . $mediaPath;
        }

        // Ajouter l'utilisateur et le statut
        $validated['user_id'] = auth()->id();
        $validated['en_ligne'] = $en_ligne;
        $validated['nb_vues'] = 0;

        $article = Article::create($validated);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article ' . ($en_ligne ? 'publié' : 'enregistré en brouillon') . ' avec succès!');
    }

    public function myArticles()
    {
        $articles = Article::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        return view('articles.my-articles', compact('articles'));
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);
        // verif si article est en ligne ou si il appartient a l'utilisateur
        if (!$article->en_ligne && (!auth()->check() || $article->user_id !== auth()->id())) {
            abort(403, 'Vous n\'avez pas accès à cet article.');
        }

        $article->increment('nb_vues');

        return view('articles.show', compact('article'));
    }
}
