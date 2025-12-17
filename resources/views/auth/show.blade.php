@extends('layouts.app')

@section('content')
    <div class="container">

        {{-- EN-TÊTE DU PROFIL --}}
        <div class="profile-header mb-5">
            <h1>{{ $user->name }}</h1>

            {{-- Compteurs --}}
            <div class="d-flex gap-3 my-3">
                <div><strong>{{ $user->suiveurs_count }}</strong> abonnés</div>
                <div><strong>{{ $user->suivis_count }}</strong> abonnements</div>
            </div>

            {{-- Bouton d'action --}}
            @auth
                @if(auth()->id() !== $user->id)
                    <form action="{{ route('users.follow', $user) }}" method="POST">
                        @csrf
                        {{-- Vérifie si je le suis déjà --}}
                        @if($user->estSuiviPar(auth()->id()))
                            <button type="submit" class="btn btn-secondary">Ne plus suivre</button>
                        @else
                            <button type="submit" class="btn btn-primary">Suivre</button>
                        @endif
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Se connecter pour suivre</a>
            @endauth
        </div>

        <hr>

        {{-- PRÉFÉRENCES (Rythmes et Ambiances) --}}
        <div class="row mb-5">
            <div class="col-md-6">
                <h3>Ses Rythmes</h3>
                @forelse($user->rythmes as $rythme)
                    <span class="badge bg-info text-dark">{{ $rythme->nom }}</span>
                @empty
                    <span class="text-muted">Aucun rythme défini.</span>
                @endforelse
            </div>
            <div class="col-md-6">
                <h3>Ses Ambiances</h3>
                @forelse($user->ambiances as $ambiance)
                    <span class="badge bg-warning text-dark">{{ $ambiance->nom }}</span>
                @empty
                    <span class="text-muted">Aucune ambiance définie.</span>
                @endforelse
            </div>
        </div>

        {{-- ARTICLES AIMÉS --}}
        <div class="liked-articles">
            <h3>Articles qu'il aime ❤️</h3>
            <div class="row">
                @forelse($user->likes as $article)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            {{-- Supposons que vous ayez une image --}}
                            {{-- <img src="{{ $article->image }}" class="card-img-top" alt="..."> --}}
                            <div class="card-body">
                                <h5 class="card-title">{{ $article->titre }}</h5>
                                <p class="card-text">{{ Str::limit($article->contenu, 80) }}</p>
                                <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-secondary">Lire</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Cet utilisateur n'a pas encore liké d'articles.</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection