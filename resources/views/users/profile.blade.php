<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Profil utilisateur</title>
</head>
<body>
    <h1>Profil de {{ $user['name'] }}</h1>

    <div>
        <img src="{{ $user['avatar_url'] }}" alt="avatar" width="96" height="96">
        <p>Followers: {{ $user['followers_count'] }} | Following: {{ $user['following_count'] }}</p>
    </div>

    <hr>

    <section>
        <h2>Articles publiés</h2>
        @if(count($articles['data']) === 0)
            <p>Aucun article publié.</p>
        @else
            <ul>
                @foreach($articles['data'] as $a)
                    <li>
                        <a href="/articles/{{ $a['slug'] ?? $a['id'] }}">{{ $a['title'] }}</a>
                        <p>{{ $a['excerpt'] }}</p>
                        <small>{{ $a['published_at'] }}</small>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    @if(!empty($drafts))
        <hr>
        <section>
            <h2>Brouillons</h2>
            @if(count($drafts) === 0)
                <p>Aucun brouillon en cours.</p>
            @else
                <ul>
                    @foreach($drafts as $d)
                        <li>
                            <span>{{ $d['title'] }}</span>
                            <p>{{ $d['excerpt'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if(!empty($liked_articles))
        <hr>
        <section>
            <h2>Articles aimés</h2>
            @if(count($liked_articles) === 0)
                <p>Aucun article aimé.</p>
            @else
                <ul>
                    @foreach($liked_articles as $l)
                        <li>
                            <a href="/articles/{{ $l['slug'] ?? $l['id'] }}">{{ $l['title'] }}</a>
                            <p>{{ $l['excerpt'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if(!empty($following))
        <hr>
        <section>
            <h2>Personnes suivies</h2>
            @if(count($following) === 0)
                <p>Vous ne suivez personne.</p>
            @else
                <ul>
                    @foreach($following as $f)
                        <li>
                            <img src="{{ $f['avatar_url'] }}" alt="avatar" width="48" height="48">
                            <a href="/users/{{ $f['id'] }}">{{ $f['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @auth
        @if(auth()->id() === $user['id'])
            <hr>
            <section>
                <h2>Modifier mon profil</h2>
                @if(session('status'))
                    <p>{{ session('status') }}</p>
                @endif
                <form method="POST" action="{{ route('users.update', $user['id']) }}">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="name">Nom</label>
                        <input id="name" name="name" value="{{ $user['name'] }}">
                    </div>

                    <div>
                        <label for="avatar">Avatar (URL ou chemin)</label>
                        <input id="avatar" name="avatar" value="{{ $user['avatar_raw'] ?? '' }}">
                    </div>

                    <div>
                        <button type="submit">Enregistrer</button>
                    </div>
                </form>
            </section>
        @endif
    @endauth

</body>
</html>
