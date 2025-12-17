@php
    use App\Models\Article;
    use Illuminate\Support\Str;
@endphp

@extends("components.layout.app")

@section('contenu')
    <div class="container my-5">

        {{-- 1. EN-TÊTE DU PROFIL --}}
        <div class="profile-header mb-5 text-center">
            <h1 class="display-4">{{ $user->name }}</h1>

            {{-- Compteurs --}}
            <div class="d-flex justify-content-center gap-4 my-3">
                <div class="text-center">
                    <span class="h4 d-block">{{ $user->suiveurs_count ?? 0 }}</span>
                    <span class="text-muted">abonnés</span>
                </div>
                <div class="text-center">
                    <span class="h4 d-block">{{ $user->suivis_count ?? 0 }}</span>
                    <span class="text-muted">abonnements</span>
                </div>
            </div>

            {{-- Bouton Suivre / Ne plus suivre (Caché si c'est mon propre profil) --}}
            @auth
                @if(auth()->id() !== $user->id)
                    <div class="mt-3">
                        <form action="{{ route('users.follow', $user) }}" method="POST">
                            @csrf
                            @if($user->estSuiviPar(auth()->id()))
                                <button type="submit" class="btn btn-secondary">Ne plus suivre</button>
                            @else
                                <button type="submit" class="btn btn-primary px-4">Suivre</button>
                            @endif
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        <hr class="my-5">

        {{-- 2. SUGGESTIONS (Uniquement si la variable existe, donc sur ma page /home) --}}
        @if(isset($similarUsers) && $similarUsers->count() > 0)
            <div class="suggestions-section mb-5">
                <h3 class="mb-4">
                    @if(isset($characteristicName) && $characteristicName)
                        Vous aimerez peut-être (Car vous écrivez sur : <em>{{ $characteristicName }}</em>)
                    @else
                        Profils suggérés pour vous
                    @endif
                </h3>

                <div class="row">
                    @foreach($similarUsers as $simUser)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $simUser->name }}</h5>
                                    @if(isset($simUser->articles_count))
                                        <p class="text-muted small">{{ $simUser->articles_count }} articles sur ce sujet</p>
                                    @endif

                                    {{-- Petit bouton suivre pour la suggestion --}}
                                    <form action="{{ route('users.follow', $simUser) }}" method="POST" class="mt-2">
                                        @csrf
                                        @if($simUser->estSuiviPar(auth()->id()))
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Suivi</button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Suivre</button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <hr class="my-5">
        @endif

        {{-- 3. ARTICLES AIMÉS --}}
        <div class="liked-articles-section">
            <h3 class="mb-4">Articles qu'il aime ❤️</h3>

            <div class="row">
                @forelse($user->likes as $article)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            @if($article->image)
                                <img src="{{ asset($article->image) }}" class="card-img-top" alt="{{ $article->titre }}" style="height: 200px; object-fit: cover;">
                            @endif

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $article->titre }}</h5>

                                {{-- Résumé propre : On convertit le markdown en HTML, on enlève les balises, puis on coupe --}}
                                <p class="card-text text-muted flex-grow-1">
                                    {{ Str::limit(strip_tags(Str::markdown($article->contenu ?? '')), 100) }}
                                </p>

                                <a href="{{ route('articles.show', $article) }}" class="btn btn-primary mt-3">Lire l'article</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light text-center">
                            Cet utilisateur n'a pas encore aimé d'articles.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
@endsection