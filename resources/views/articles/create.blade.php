@extends('components.layout.app')

@section('contenu')
    <div class="create-article-container">
        <h1>Créer un article</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="article-form">
            @csrf

            <!-- Titre -->
            <div class="form-group">
                <label for="titre">Titre *</label>
                <input
                    type="text"
                    id="titre"
                    name="titre"
                    class="form-control @error('titre') is-invalid @enderror"
                    value="{{ old('titre') }}"
                    required
                >
                @error('titre')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Résumé -->
            <div class="form-group">
                <label for="resume">Résumé *</label>
                <textarea
                    id="resume"
                    name="resume"
                    class="form-control @error('resume') is-invalid @enderror"
                    rows="3"
                    required
                >{{ old('resume') }}</textarea>
                @error('resume')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Texte -->
            <div class="form-group">
                <label for="texte">Texte *</label>
                <textarea
                    id="texte"
                    name="texte"
                    class="form-control @error('texte') is-invalid @enderror"
                    rows="8"
                    required
                >{{ old('texte') }}</textarea>
                @error('texte')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Image -->
            <div class="form-group">
                <label for="image">Photo d'accroche *</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    class="form-control @error('image') is-invalid @enderror"
                    accept="image/*"
                    required
                >
                @error('image')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Média son -->
            <div class="form-group">
                <label for="media">Média son *</label>
                <input
                    type="file"
                    id="media"
                    name="media"
                    class="form-control @error('media') is-invalid @enderror"
                    accept="audio/*"
                    required
                >
                @error('media')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Rythme -->
            <div class="form-group">
                <label for="rythme_id">Rythme *</label>
                <select
                    id="rythme_id"
                    name="rythme_id"
                    class="form-control @error('rythme_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Sélectionner un rythme --</option>
                    @foreach ($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" @selected(old('rythme_id') == $rythme->id)>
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
                <label for="accessibilite_id">Accessibilité *</label>
                <select
                    id="accessibilite_id"
                    name="accessibilite_id"
                    class="form-control @error('accessibilite_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Sélectionner une accessibilité --</option>
                    @foreach ($accessibilites as $accessibilite)
                        <option value="{{ $accessibilite->id }}" @selected(old('accessibilite_id') == $accessibilite->id)>
                            {{ $accessibilite->texte }}
                        </option>
                    @endforeach
                </select>
                @error('accessibilite_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Conclusion -->
            <div class="form-group">
                <label for="conclusion_id">Conclusion *</label>
                <select
                    id="conclusion_id"
                    name="conclusion_id"
                    class="form-control @error('conclusion_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Sélectionner une conclusion --</option>
                    @foreach ($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}" @selected(old('conclusion_id') == $conclusion->id)>
                            {{ $conclusion->texte }}
                        </option>
                    @endforeach
                </select>
                @error('conclusion_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="form-actions">
                <button type="submit" name="action" value="publish" class="btn btn-primary">Publier</button>
                <button type="submit" name="action" value="draft" class="btn btn-secondary" onclick="return validateForm()">Garder en brouillon</button>
                <a href="{{ route('articles.index') }}" class="btn btn-tertiary">Annuler</a>
            </div>
        </form>
    </div>

    <script>
        function validateForm() {
            const titre = document.getElementById('titre').value.trim();
            const resume = document.getElementById('resume').value.trim();
            const texte = document.getElementById('texte').value.trim();
            const image = document.getElementById('image').files.length;
            const media = document.getElementById('media').files.length;
            const rythmeId = document.getElementById('rythme_id').value;
            const accessibiliteId = document.getElementById('accessibilite_id').value;
            const conclusionId = document.getElementById('conclusion_id').value;

            if (!titre || !resume || !texte || !image || !media || !rythmeId || !accessibiliteId || !conclusionId) {
                alert('Veuillez remplir tous les champs obligatoires avant de garder en brouillon.');
                return false;
            }
            return true;
        }
    </script>

    <style>
        .create-article-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .create-article-container h1 {
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .article-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 8px;
            color: #2c3e50;
        }

        .form-control {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
        }

        .form-control.is-invalid {
            border-color: #e74c3c;
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
        }

        .btn-tertiary {
            background-color: #ecf0f1;
            color: #2c3e50;
            border: 1px solid #bdc3c7;
        }

        .btn-tertiary:hover {
            background-color: #d5dbdb;
        }
    </style>
@endsection

