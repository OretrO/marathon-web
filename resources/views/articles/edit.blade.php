@extends('components.layout.app')

@section('contenu')
    <div class="create-article-container">
        <div class="create-article-header">
            <div class="header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </div>
            <h1>Modifier l'article</h1>
            <p class="header-subtitle">Mettez à jour vos informations</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div>
                    <strong>Erreurs dans le formulaire :</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('articles.update', $article->id) }}" enctype="multipart/form-data" class="article-form" id="articleForm">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            @method('PATCH')

            <div class="form-section">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    Informations générales
                </h2>

                <!-- Titre -->
                <div class="form-group">
                    <label for="titre">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="4 7 4 4 20 4 20 7"></polyline>
                            <line x1="9" y1="20" x2="15" y2="20"></line>
                            <line x1="12" y1="4" x2="12" y2="20"></line>
                        </svg>
                        Titre *
                    </label>
                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        class="form-control @error('titre') is-invalid @enderror"
                        value="{{ old('titre', $article->titre) }}"
                        placeholder="Un titre accrocheur pour votre article"
                        required
                    >
                    @error('titre')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Résumé -->
                <div class="form-group">
                    <label for="resume">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="17" y1="10" x2="3" y2="10"></line>
                            <line x1="21" y1="6" x2="3" y2="6"></line>
                            <line x1="21" y1="14" x2="3" y2="14"></line>
                            <line x1="17" y1="18" x2="3" y2="18"></line>
                        </svg>
                        Résumé *
                    </label>
                    <textarea
                        id="resume"
                        name="resume"
                        class="form-control @error('resume') is-invalid @enderror"
                        rows="3"
                        placeholder="Une brève description de votre article..."
                        required
                    >{{ old('resume', $article->resume) }}</textarea>
                    @error('resume')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Texte -->
                <div class="form-group">
                    <label for="texte">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                        Texte *
                    </label>
                    <textarea
                        id="texte"
                        name="texte"
                        class="form-control @error('texte') is-invalid @enderror"
                        rows="10"
                        placeholder="Le contenu complet de votre article (Markdown supporté)..."
                        required
                    >{{ old('texte', $article->texte) }}</textarea>
                    @error('texte')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    <p class="form-hint">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-orange);">
                            <path d="M9 18h6"></path>
                            <path d="M10 22h4"></path>
                            <path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"></path>
                        </svg>
                        Vous pouvez utiliser le format Markdown pour mettre en forme votre texte.
                    </p>
                </div>
            </div>

            <div class="form-section">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    Médias
                </h2>

                <!-- Image -->
                <div class="form-group">
                    <label for="image">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        Photo d'accroche
                    </label>
                    <div class="file-input-wrapper">
                        <input
                            type="file"
                            id="image"
                            name="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept="image/*"
                        >
                        <span>Choisir une image</span>
                    </div>
                    @error('image')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    @if($article->image)
                        <div style="margin-top: 1rem;">
                            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 0.5rem;">Image actuelle :</p>
                            <img src="{{ asset($article->image) }}" alt="Image actuelle" style="max-width: 200px; border-radius: 8px;">
                        </div>
                    @endif
                </div>

                <!-- Audio -->
                <div class="form-group">
                    <label for="media">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 18V5l12-2v13"></path>
                            <circle cx="6" cy="18" r="3"></circle>
                            <circle cx="18" cy="16" r="3"></circle>
                        </svg>
                        Fichier audio
                    </label>
                    <div class="file-input-wrapper">
                        <input
                            type="file"
                            id="media"
                            name="media"
                            class="form-control @error('media') is-invalid @enderror"
                            accept="audio/*"
                        >
                        <span>Choisir un fichier audio</span>
                    </div>
                    @error('media')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    @if($article->media)
                        <div style="margin-top: 1rem;">
                            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 0.5rem;">Audio actuel :</p>
                            <audio controls src="{{ $article->media }}" style="width: 100%; max-width: 300px;"></audio>
                        </div>
                    @endif
                </div>
            </div>

            <div class="form-section">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                    Catégorisation
                </h2>

                <div class="form-row">
                    <!-- Rythme -->
                    <div class="form-group">
                        <label for="rythme_id">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polygon points="10 8 16 12 10 16 10 8"></polygon>
                            </svg>
                            Rythme *
                        </label>
                        <select
                            id="rythme_id"
                            name="rythme_id"
                            class="form-control @error('rythme_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Sélectionner un rythme --</option>
                            @php
                                $rythmes = \App\Models\Rythme::all();
                            @endphp
                            @foreach ($rythmes as $rythme)
                                <option value="{{ $rythme->id }}" @selected(old('rythme_id', $article->rythme_id) == $rythme->id)>
                                    {{ $rythme->texte }}
                                </option>
                            @endforeach
                        </select>
                        @error('rythme_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Accessibilité -->
                    <div class="form-group">
                        <label for="accessibilite_id">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            Accessibilité *
                        </label>
                        <select
                            id="accessibilite_id"
                            name="accessibilite_id"
                            class="form-control @error('accessibilite_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Sélectionner une accessibilité --</option>
                            @php
                                $accessibilites = \App\Models\Accessibilite::all();
                            @endphp
                            @foreach ($accessibilites as $accessibilite)
                                <option value="{{ $accessibilite->id }}" @selected(old('accessibilite_id', $article->accessibilite_id) == $accessibilite->id)>
                                    {{ $accessibilite->texte }}
                                </option>
                            @endforeach
                        </select>
                        @error('accessibilite_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Conclusion -->
                <div class="form-group">
                    <label for="conclusion_id">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        Conclusion *
                    </label>
                    <select
                        id="conclusion_id"
                        name="conclusion_id"
                        class="form-control @error('conclusion_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Sélectionner une conclusion --</option>
                        @php
                            $conclusions = \App\Models\Conclusion::all();
                        @endphp
                        @foreach ($conclusions as $conclusion)
                            <option value="{{ $conclusion->id }}" @selected(old('conclusion_id', $article->conclusion_id) == $conclusion->id)>
                                {{ $conclusion->texte }}
                            </option>
                        @endforeach
                    </select>
                    @error('conclusion_id')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    Paramètres
                </h2>

                <!-- Statut -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="en_ligne" name="en_ligne" value="1" {{ $article->en_ligne ? 'checked' : '' }} class="checkbox-input">
                        <span class="checkbox-custom">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </span>
                        <span class="checkbox-text">Publier l'article</span>
                    </label>
                    <p class="form-hint">Cochez cette case pour que l'article soit visible publiquement.</p>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Enregistrer les modifications
                </button>
                <a href="{{ route('articles.show', $article->id) }}" class="btn btn-tertiary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection

