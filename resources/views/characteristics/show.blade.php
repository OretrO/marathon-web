@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <h1>{{ ucfirst($characteristic['type']) }} : {{ $characteristic['texte'] }}</h1>

        @if(count($articles['data']) === 0)
            <p>Aucun article associé.</p>
        @else
            <ul>
                @foreach($articles['data'] as $a)
                    <li>
                        <a href="/articles/{{ $a['slug'] ?? $a['id'] }}">{{ $a['title'] }}</a>
                        <p>{{ $a['excerpt'] }}</p>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- Pagination basique via meta --}}
        @if(isset($articles['meta']) && $articles['meta']['last_page'] > 1)
            <div>
                <p>Page {{ $articles['meta']['current_page'] }} / {{ $articles['meta']['last_page'] }}</p>
            </div>
        @endif
    </div>
@endsection

