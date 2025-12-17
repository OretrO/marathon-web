<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Profil de {{ $user['name'] }}</title>
    <style>
        .badge { background: #eee; padding: 2px 8px; border-radius: 4px; margin-right: 5px; font-size: 0.9em; }
        .header { display: flex; align-items: center; gap: 20px; }
        .stats { color: #666; }
        .btn-follow { padding: 5px 15px; cursor: pointer; }
    </style>
</head>
<body>

{{-- 1. EN-TÊTE AVEC BOUTON SUIVRE --}}
<div class="header">
    <img src="{{ $user['avatar_url'] ?? 'https://via.placeholder.com/96' }}" alt="avatar" width="96" height="96" style="border-radius:50%">

    <div>
        <h1>Profil de {{ $user['name'] }}</h1>

        <p class="stats">
            <strong>{{ $user['followers_count'] }}</strong> abonnés |
            <strong>{{ $user['following_count'] }}</strong> abonnements
        </p>

        {{-- Logique du bouton Suivre --}}
        @auth
            @if(auth()->id() !== $user['id'])
                <form method="POST" action="{{ route('users.follow', $user['id']) }}">
                    @csrf
                    {{-- On utilise le booléen calculé par le contrôleur --}}
                    @if($user['is_followed_by_me'])
                        <button type="submit" class="btn-follow">Ne plus suivre</button>
                    @else
                        <button type="submit" class="btn-follow">Suivre</button>
                    @endif
                </form>
            @endif
        @else
            <a href="{{ route('login') }}">Se connecter pour suivre</a>
        @endauth
    </div>
</div>

<hr>

{{-- 2. PRÉFÉRENCES (VIBES) --}}
@if(!empty($preferences['rythmes']) || !empty($preferences['ambiances']))
    <section>
        <h3>Ses Vibes</h3>

        @if(!empty($preferences['rythmes']))
            <div>
                <strong>Rythmes :</strong>
                @foreach($preferences['rythmes'] as $r)
                    <span class="badge">{{ $r['nom'] }}</span>
                @endforeach
            </div>
        @endif

        @if(!empty($preferences['ambiances']))
            <div style="margin-top:5px;">
                <strong>Ambiances :</strong>
                @foreach($preferences['ambiances'] as $a)
                    <span class="badge">{{ $a['nom'] }}</span>
                @endforeach
            </div>
        @endif
    </section>
    <hr>
@endif

{{-- 3. ARTICLES PUBLIÉS --}}
<section>
    <h2>Articles publiés</h2>
    @if(empty($articles['data']))
        <p>Aucun article publié.</p>
    @else
        <ul>
            @foreach($articles['data'] as $a)
                <li>
                    {{-- Gestion du lien avec slug ou ID --}}
                    <a href="{{ route('articles.show', $a['slug'] ?? $a['id']) }}">{{ $a['title'] }}</a>
                    <p>{{ $a['excerpt'] }}</p>
                    <small>Publié le : {{ $a['published_at'] }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</section>

{{-- 4. ARTICLES AIMÉS (Public maintenant) --}}
@if(!empty($liked_articles))
    <hr>
    <section>
        <h2>Articles qu'il aime ❤️</h2>
        <ul>
            @foreach($liked_articles as $l)
                <li>
                    <a href="{{ route('articles.show', $l['slug'] ?? $l['id']) }}">{{ $l['title'] }}</a>
                    <p>{{ $l['excerpt'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- 5. BROUILLONS (Visible seulement par le proprio - géré par le contrôleur) --}}
@if(!empty($drafts))
    <hr>
    <section style="background-color: #f9f9f9; padding: 10px;">
        <h2>Mes Brouillons (Privé)</h2>
        <ul>
            @foreach($drafts as $d)
                <li>
                    <span>{{ $d['title'] }}</span> <em>(Brouillon)</em>
                    <p>{{ $d['excerpt'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- 6. LISTE DES GENS SUIVIS (Visible seulement par le proprio si défini dans le controller) --}}
@if(!empty($following_list))
    <hr>
    <section>
        <h2>Personnes que je suis</h2>
        <ul>
            @foreach($following_list as $f)
                <li>
                    <a href="{{ route('users.show', $f['id']) }}">{{ $f['name'] }}</a>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- 7. FORMULAIRE DE MODIFICATION (Proprio uniquement) --}}
@auth
    @if(auth()->id() === $user['id'])
        <hr>
        <section>
            <h2>Modifier mon profil</h2>
            @if(session('status'))
                <p style="color: green">{{ session('status') }}</p>
            @endif

            {{-- Affichage des erreurs de validation --}}
            @if($errors->any())
                <div style="color: red">
                    <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('users.update', $user['id']) }}">
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 10px;">
                    <label for="name">Nom :</label><br>
                    <input id="name" name="name" value="{{ old('name', $user['name']) }}">
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="avatar">Avatar (URL) :</label><br>
                    <input id="avatar" name="avatar" value="{{ old('avatar', $user['avatar_url']) }}">
                </div>

                <button type="submit">Enregistrer</button>
            </form>
        </section>
    @endif
@endauth

</body>
</html>