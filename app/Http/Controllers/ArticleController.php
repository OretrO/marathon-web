<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use App\Notifications\NewArticlePublished;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $searchQuery = $request->input('query');


        $articlesQuery = Article::query();


        $articlesQuery->where(function($query) {
            $query->where('en_ligne', 1); // Articles actifs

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
        $articles = $articlesQuery->orderBy('created_at', 'desc')->paginate(12);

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
        $en_ligne = $request->input('action') === 'publish';

        if ($en_ligne) {
            $validated = $request->validate([
                'titre' => 'required|string|max:255',
                'resume' => 'required|string',
                'texte' => 'required|string',
                'rythme_id' => 'required|exists:rythmes,id',
                'accessibilite_id' => 'required|exists:accessibilites,id',
                'conclusion_id' => 'required|exists:conclusions,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'media' => 'nullable|mimes:mp3,wav,ogg|max:10240',
            ]);
        } else {
            $validated = $request->validate([
                'titre' => 'required|string|max:255',
                'resume' => 'nullable|string',
                'texte' => 'nullable|string',
                'rythme_id' => 'nullable|exists:rythmes,id',
                'accessibilite_id' => 'nullable|exists:accessibilites,id',
                'conclusion_id' => 'nullable|exists:conclusions,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'media' => 'nullable|mimes:mp3,wav,ogg|max:10240',
            ]);

            // Remplacer les null par des chaînes vides
            $validated['resume'] = $validated['resume'] ?? '';
            $validated['texte'] = $validated['texte'] ?? '';
            $validated['image'] = $validated['image'] ?? '';
            $validated['media'] = $validated['media'] ?? '';

            // Utiliser l'ID 1 par défaut pour les relations
            $validated['rythme_id'] = $validated['rythme_id'] ?? 1;
            $validated['accessibilite_id'] = $validated['accessibilite_id'] ?? 1;
            $validated['conclusion_id'] = $validated['conclusion_id'] ?? 1;
        }


        // Ajouter l'utilisateur et le statut
        $validated['user_id'] = auth()->id();
        $validated['en_ligne'] = $en_ligne;
        $validated['nb_vues'] = 0;

        $article = Article::create($validated);

        // Si l'article est publié, notifier les followers
        if ($en_ligne && auth()->user()) {
            $followers = auth()->user()->suiveurs;
            foreach ($followers as $follower) {
                $follower->notify(new NewArticlePublished($article));
            }
        }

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
        $article = Article::with(['avis.user'])->findOrFail($id);
        // verif si article est en ligne ou si il appartient a l'utilisateur
        if (!$article->en_ligne && (!auth()->check() || $article->user_id !== auth()->id())) {
            abort(403, 'Vous n\'avez pas accès à cet article.');
        }

        $article->increment('nb_vues');

        return view('articles.show', compact('article'));
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        if (! auth()->check() || auth()->id() !== $article->user_id) {
            abort(403);
        }

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.edit', compact('article', 'rythmes', 'accessibilites', 'conclusions'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        if (! auth()->check() || auth()->id() !== $article->user_id) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $wasOffline = !$article->en_ligne;

        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['required', 'string'],
            'texte' => ['required', 'string'],
            'rythme_id' => ['nullable', 'exists:rythmes,id'],
            'accessibilite_id' => ['nullable', 'exists:accessibilites,id'],
            'conclusion_id' => ['nullable', 'exists:conclusions,id'],
            'en_ligne' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'image', 'max:5120'], // max 5MB
            'media' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/mp3,audio/*', 'max:10240'], // max 10MB
            'image_url' => ['nullable', 'url'],
            'media_url' => ['nullable', 'url'],
        ]);

        // Gérer l'image : upload ou URL
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/images');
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

        // Si l'article vient d'être publié (passage de brouillon à publié)
        if ($wasOffline && $data['en_ligne'] && auth()->user()) {
            $followers = auth()->user()->suiveurs;
            foreach ($followers as $follower) {
                $follower->notify(new NewArticlePublished($article));
            }
        }

        return redirect()->route('articles.show', $article->id)->with('status', 'Article mis à jour');
    }

    public function toggleStatus(Article $article)
    {
        // Vérifier que l'utilisateur est bien le propriétaire de l'article
        if ($article->user_id !== auth()->id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet article.');
        }

        // Inverser le statut en_ligne
        $article->en_ligne = !$article->en_ligne;
        $article->save();

        $status = $article->en_ligne ? 'activé' : 'désactivé';

        return redirect()->back()->with('success', "L'article a été {$status} avec succès.");
    }

    public function storeComment(Request $request, Article $article)
    {
        $validated = $request->validate([
            'contenu' => 'required|string|min:3|max:1000',
        ]);

        $article->avis()->create([
            'contenu' => $validated['contenu'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Commentaire ajouté avec succès !');
    }
}
