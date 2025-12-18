<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
use App\Notifications\NewArticlePublished;
use App\Notifications\ArticleCommented;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        // Valider et sanitiser l'entrée de recherche
        $request->validate([
            'query' => 'nullable|string|max:255',
        ]);

        $searchQuery = $request->input('query');

        // Sanitiser la requête de recherche
        if ($searchQuery) {
            $searchQuery = trim(strip_tags($searchQuery));
        }

        $articlesQuery = Article::query();

        $articlesQuery->where(function($query) {
            $query->where('en_ligne', 1); // Articles actifs

            if (auth()->check()) {
                $query->orWhere('user_id', auth()->id());
            }
        });

        // Si une recherche est effectuée, ajouter les filtres de recherche de manière sécurisée
        if ($searchQuery) {
            $articlesQuery->where(function($query) use ($searchQuery) {
                // Utilisation de bindings pour éviter les injections SQL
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

        // Définir les règles de validation avec messages personnalisés
        $rules = [
            'titre' => 'required|string|max:255',
            'resume' => $en_ligne ? 'required|string|max:1000' : 'nullable|string|max:1000',
            'texte' => $en_ligne ? 'required|string|max:50000' : 'nullable|string|max:50000',
            'rythme_id' => $en_ligne ? 'required|exists:rythmes,id' : 'nullable|exists:rythmes,id',
            'accessibilite_id' => $en_ligne ? 'required|exists:accessibilites,id' : 'nullable|exists:accessibilites,id',
            'conclusion_id' => $en_ligne ? 'required|exists:conclusions,id' : 'nullable|exists:conclusions,id',
            'image' => $en_ligne ? 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120' : 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'media' => $en_ligne ? 'required|mimes:mp3,wav,ogg,m4a|max:20480' : 'nullable|mimes:mp3,wav,ogg,m4a|max:20480',
        ];

        $messages = [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'resume.required' => 'Le résumé est obligatoire pour publier un article.',
            'resume.max' => 'Le résumé ne peut pas dépasser 1000 caractères.',
            'texte.required' => 'Le texte est obligatoire pour publier un article.',
            'texte.max' => 'Le texte ne peut pas dépasser 50000 caractères.',
            'rythme_id.required' => 'Le rythme est obligatoire pour publier un article.',
            'rythme_id.exists' => 'Le rythme sélectionné n\'existe pas.',
            'accessibilite_id.required' => 'L\'accessibilité est obligatoire pour publier un article.',
            'accessibilite_id.exists' => 'L\'accessibilité sélectionnée n\'existe pas.',
            'conclusion_id.required' => 'La conclusion est obligatoire pour publier un article.',
            'conclusion_id.exists' => 'La conclusion sélectionnée n\'existe pas.',
            'image.required' => 'Une image est obligatoire pour publier un article.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format: jpeg, png, jpg, gif ou webp.',
            'image.max' => 'L\'image ne peut pas dépasser 5 Mo.',
            'media.required' => 'Un fichier audio est obligatoire pour publier un article.',
            'media.mimes' => 'Le fichier audio doit être au format: mp3, wav, ogg ou m4a.',
            'media.max' => 'Le fichier audio ne peut pas dépasser 20 Mo.',
        ];

        $validated = $request->validate($rules, $messages);

        // Sanitiser les entrées texte pour éviter les injections XSS
        $validated['titre'] = strip_tags($validated['titre']);
        $validated['resume'] = $validated['resume'] ?? '';
        $validated['texte'] = $validated['texte'] ?? '';

        // Gérer l'upload de l'image de manière sécurisée
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            // Générer un nom unique et sécurisé
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('public/images', $imageName);
            $validated['image'] = '/storage/images/' . $imageName;
        } else {
            $validated['image'] = null;
        }

        // Gérer l'upload du fichier audio de manière sécurisée
        if ($request->hasFile('media')) {
            $media = $request->file('media');
            // Générer un nom unique et sécurisé
            $mediaName = time() . '_' . uniqid() . '.' . $media->getClientOriginalExtension();
            $mediaPath = $media->storeAs('public/media', $mediaName);
            $validated['media'] = '/storage/media/' . $mediaName;
        } else {
            $validated['media'] = '';
        }

        // Valeurs par défaut pour les brouillons
        if (!$en_ligne) {
            $validated['rythme_id'] = $validated['rythme_id'] ?? 1;
            $validated['accessibilite_id'] = $validated['accessibilite_id'] ?? 1;
            $validated['conclusion_id'] = $validated['conclusion_id'] ?? 1;
            $validated['image'] = $validated['image'] ?? 'images/no-profile-picture.png';
            $validated['resume'] = $validated['resume'] ?? '';
            $validated['texte'] = $validated['texte'] ?? '';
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
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet article.');
        }

        $wasOffline = !$article->en_ligne;
        $en_ligne = $request->has('en_ligne') ? 1 : 0;

        // Adapter les règles de validation en fonction du statut
        $rules = [
            'titre' => 'required|string|max:255',
            'resume' => $en_ligne ? 'required|string|max:1000' : 'nullable|string|max:1000',
            'texte' => $en_ligne ? 'required|string|max:50000' : 'nullable|string|max:50000',
            'rythme_id' => $en_ligne ? 'required|exists:rythmes,id' : 'nullable|exists:rythmes,id',
            'accessibilite_id' => $en_ligne ? 'required|exists:accessibilites,id' : 'nullable|exists:accessibilites,id',
            'conclusion_id' => $en_ligne ? 'required|exists:conclusions,id' : 'nullable|exists:conclusions,id',
            'en_ligne' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'media' => 'nullable|mimes:mp3,wav,ogg,m4a|max:20480',
            'image_url' => 'nullable|url|max:500',
            'media_url' => 'nullable|url|max:500',
        ];

        $messages = [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'resume.required' => 'Le résumé est obligatoire pour publier un article.',
            'resume.max' => 'Le résumé ne peut pas dépasser 1000 caractères.',
            'texte.required' => 'Le texte est obligatoire pour publier un article.',
            'texte.max' => 'Le texte ne peut pas dépasser 50000 caractères.',
            'rythme_id.required' => 'Le rythme est obligatoire pour publier un article.',
            'rythme_id.exists' => 'Le rythme sélectionné n\'existe pas.',
            'accessibilite_id.required' => 'L\'accessibilité est obligatoire pour publier un article.',
            'accessibilite_id.exists' => 'L\'accessibilité sélectionnée n\'existe pas.',
            'conclusion_id.required' => 'La conclusion est obligatoire pour publier un article.',
            'conclusion_id.exists' => 'La conclusion sélectionnée n\'existe pas.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format: jpeg, png, jpg, gif ou webp.',
            'image.max' => 'L\'image ne peut pas dépasser 5 Mo.',
            'media.mimes' => 'Le fichier audio doit être au format: mp3, wav, ogg ou m4a.',
            'media.max' => 'Le fichier audio ne peut pas dépasser 20 Mo.',
            'image_url.url' => 'L\'URL de l\'image n\'est pas valide.',
            'media_url.url' => 'L\'URL du média n\'est pas valide.',
        ];

        $data = $request->validate($rules, $messages);

        // Sanitiser les entrées texte
        $data['titre'] = strip_tags($data['titre']);
        $data['resume'] = $data['resume'] ?? '';
        $data['texte'] = $data['texte'] ?? '';

        // Valeurs par défaut pour les brouillons
        if (!$en_ligne) {
            $data['rythme_id'] = $data['rythme_id'] ?? $article->rythme_id ?? 1;
            $data['accessibilite_id'] = $data['accessibilite_id'] ?? $article->accessibilite_id ?? 1;
            $data['conclusion_id'] = $data['conclusion_id'] ?? $article->conclusion_id ?? 1;
        }

        // Vérifier les champs obligatoires pour la publication
        if ($en_ligne) {
            $missingFields = [];

            if (empty($data['resume'])) {
                $missingFields[] = 'Résumé';
            }
            if (empty($data['texte'])) {
                $missingFields[] = 'Texte';
            }
            if (empty($data['rythme_id'])) {
                $missingFields[] = 'Rythme';
            }
            if (empty($data['accessibilite_id'])) {
                $missingFields[] = 'Accessibilité';
            }
            if (empty($data['conclusion_id'])) {
                $missingFields[] = 'Conclusion';
            }

            $mediaExists = ($article->media && $article->media !== '');
            if (!$mediaExists && !$request->hasFile('media') && empty($data['media_url'] ?? '')) {
                $missingFields[] = 'Fichier audio';
            }

            if (!empty($missingFields)) {
                $fieldList = implode(', ', $missingFields);
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Champs obligatoires manquants pour publier : ' . $fieldList);
            }
        }

        // Gérer l'image : upload ou URL
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe et n'est pas une URL externe
            if ($article->image && !filter_var($article->image, FILTER_VALIDATE_URL)) {
                $oldImagePath = public_path(ltrim($article->image, '/'));
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/images', $imageName);
            $data['image'] = '/storage/images/' . $imageName;
        } elseif (!empty($data['image_url'])) {
            // Valider que l'URL est sûre
            if (filter_var($data['image_url'], FILTER_VALIDATE_URL)) {
                $data['image'] = $data['image_url'];
            }
            unset($data['image_url']);
        } else {
            // Conserver l'image actuelle si aucun changement
            unset($data['image']);
        }

        // Gérer le media : upload ou URL
        if ($request->hasFile('media')) {
            // Supprimer l'ancien média si il existe et n'est pas une URL externe
            if ($article->media && $article->media !== '' && !filter_var($article->media, FILTER_VALIDATE_URL)) {
                $oldMediaPath = public_path(ltrim($article->media, '/'));
                if (file_exists($oldMediaPath)) {
                    @unlink($oldMediaPath);
                }
            }

            $media = $request->file('media');
            $mediaName = time() . '_' . uniqid() . '.' . $media->getClientOriginalExtension();
            $media->storeAs('public/media', $mediaName);
            $data['media'] = '/storage/media/' . $mediaName;
        } elseif (!empty($data['media_url'])) {
            // Valider que l'URL est sûre
            if (filter_var($data['media_url'], FILTER_VALIDATE_URL)) {
                $data['media'] = $data['media_url'];
            }
            unset($data['media_url']);
        } else {
            // Conserver le média actuel si aucun changement
            unset($data['media']);
        }


        // Gérer le statut en_ligne (checkbox)
        $data['en_ligne'] = $en_ligne;

        $article->update($data);

        // Si l'article vient d'être publié (passage de brouillon à publié)
        if ($wasOffline && $data['en_ligne'] && auth()->user()) {
            $followers = auth()->user()->suiveurs;
            foreach ($followers as $follower) {
                $follower->notify(new NewArticlePublished($article));
            }
        }

        return redirect()->route('articles.show', $article->id)->with('success', 'Article mis à jour avec succès !');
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
        // Vérifier que l'article est publié
        if (!$article->en_ligne) {
            abort(403, 'Vous ne pouvez pas commenter un article non publié.');
        }

        $validated = $request->validate([
            'contenu' => 'required|string|min:3|max:1000',
        ], [
            'contenu.required' => 'Le contenu du commentaire est obligatoire.',
            'contenu.min' => 'Le commentaire doit contenir au moins 3 caractères.',
            'contenu.max' => 'Le commentaire ne peut pas dépasser 1000 caractères.',
        ]);

        // Sanitiser le contenu pour éviter les injections XSS
        $validated['contenu'] = htmlspecialchars($validated['contenu'], ENT_QUOTES, 'UTF-8');

        $article->avis()->create([
            'contenu' => $validated['contenu'],
            'user_id' => auth()->id(),
        ]);

        // Envoyer une notification à l'auteur si ce n'est pas lui qui commente
        if ($article->user_id !== auth()->id()) {
            $article->editeur->notify(new ArticleCommented($article, auth()->user(), $validated['contenu']));
        }

        return redirect()->back()->with('success', 'Commentaire ajouté avec succès !');
    }
}
