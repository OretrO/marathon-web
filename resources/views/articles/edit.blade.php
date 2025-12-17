@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <h1>Modifier l'article</h1>

        @if(session('status'))
            <p>{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('articles.update', $article->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div>
                <label for="titre">Titre</label>
                <input id="titre" name="titre" value="{{ old('titre', $article->titre) }}" required>
            </div>

            <div>
                <label for="resume">Résumé</label>
                <textarea id="resume" name="resume" required>{{ old('resume', $article->resume) }}</textarea>
            </div>

            <div>
                <label for="texte">Texte</label>
                <textarea id="texte" name="texte" required>{{ old('texte', $article->texte) }}</textarea>
            </div>

            <div>
                <label for="image">Image (upload)</label>
                <input type="file" id="image" name="image" accept="image/*">
                <div>Ou URL : <input type="url" name="image_url" value="{{ old('image_url', $article->image) }}"></div>
                @if($article->image)
                    <div>Image actuelle: <img src="{{ asset($article->image) }}" alt="image" style="max-width:150px"></div>
                @endif
            </div>

            <div>
                <label for="media">Audio (upload)</label>
                <input type="file" id="media" name="media" accept="audio/*">
                <div>Ou URL : <input type="url" name="media_url" value="{{ old('media_url', $article->media) }}"></div>
                @if($article->media)
                    <div>Audio actuel: <audio controls src="{{ $article->media }}"></audio></div>
                @endif
            </div>

            <div>
                <label for="en_ligne">Mettre en ligne</label>
                <input type="checkbox" id="en_ligne" name="en_ligne" {{ $article->en_ligne ? 'checked' : '' }}>
            </div>

            <div>
                <button type="submit">Enregistrer</button>
            </div>
        </form>
    </div>
@endsection

