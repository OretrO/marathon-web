@extends('components.layout.app')

@section('contenu')
    <div class="edit-article-container">
        <div class="edit-article-card animate-fade-in-up">
            <div class="edit-article-header">
                <h1>
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="edit-icon">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Modifier l'article
                </h1>
                <a href="{{ route('articles.show', $article->id) }}" class="bb-btn bb-btn--secondary bb-btn--sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Retour
                </a>
            </div>

            @if(session('status'))
                <div class="bb-alert bb-alert--success animate-fade-in-up">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('articles.update', $article->id) }}" enctype="multipart/form-data" class="edit-form">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                @method('PATCH')

                <div class="form-group animate-fade-in-up delay-100">
                    <label for="titre" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Titre
                    </label>
                    <input type="text" id="titre" name="titre" value="{{ old('titre', $article->titre) }}" required class="form-input">
                    @error('titre')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group animate-fade-in-up delay-200">
                    <label for="resume" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="17" y1="10" x2="3" y2="10"></line>
                            <line x1="21" y1="6" x2="3" y2="6"></line>
                            <line x1="21" y1="14" x2="3" y2="14"></line>
                            <line x1="17" y1="18" x2="3" y2="18"></line>
                        </svg>
                        Résumé
                    </label>
                    <textarea id="resume" name="resume" required class="form-textarea" rows="3">{{ old('resume', $article->resume) }}</textarea>
                    @error('resume')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group animate-fade-in-up delay-300">
                    <label for="texte" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        Contenu
                    </label>
                    <textarea id="texte" name="texte" required class="form-textarea form-textarea--lg" rows="10">{{ old('texte', $article->texte) }}</textarea>
                    @error('texte')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group animate-fade-in-up delay-400">
                        <label for="image" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            Image (upload)
                        </label>
                        <input type="file" id="image" name="image" accept="image/*" class="form-file">
                        <div class="form-help">
                            <span>Ou URL :</span>
                            <input type="url" name="image_url" value="{{ old('image_url', $article->image) }}" class="form-input form-input--sm" placeholder="https://...">
                        </div>
                        @if($article->image)
                            <div class="current-media">
                                <span class="current-media__label">Image actuelle :</span>
                                <img src="{{ asset($article->image) }}" alt="image" class="current-media__preview">
                            </div>
                        @endif
                    </div>

                    <div class="form-group animate-fade-in-up delay-500">
                        <label for="media" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 18V5l12-2v13"></path>
                                <circle cx="6" cy="18" r="3"></circle>
                                <circle cx="18" cy="16" r="3"></circle>
                            </svg>
                            Audio (upload)
                        </label>
                        <input type="file" id="media" name="media" accept="audio/*" class="form-file">
                        <div class="form-help">
                            <span>Ou URL :</span>
                            <input type="url" name="media_url" value="{{ old('media_url', $article->media) }}" class="form-input form-input--sm" placeholder="https://...">
                        </div>
                        @if($article->media)
                            <div class="current-media">
                                <span class="current-media__label">Audio actuel :</span>
                                <audio controls src="{{ $article->media }}" class="current-media__audio"></audio>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="form-group form-group--checkbox animate-fade-in-up delay-600">
                    <label class="checkbox-label">
                        <input type="checkbox" id="en_ligne" name="en_ligne" {{ $article->en_ligne ? 'checked' : '' }} class="checkbox-input">
                        <span class="checkbox-custom">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </span>
                        <span class="checkbox-text">Mettre en ligne</span>
                    </label>
                </div>

                <div class="form-actions animate-fade-in-up delay-700">
                    <button type="submit" class="bb-btn bb-btn--primary bb-btn--lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    
@endsection

