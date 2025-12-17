@extends('components.layout.app')

@section('contenu')
    <div class="container">
        <h1>{{ $type === 'rythme' ? 'Rythmes' : 'Accessibilités' }}</h1>

        @if(count($items) === 0)
            <p>Aucune étiquette disponible.</p>
        @else
            <ul>
                @foreach($items as $it)
                    @if($type === 'rythme')
                        <li><a href="{{ route('rythmes.show', $it->id) }}">{{ $it->texte }}</a></li>
                    @else
                        <li><a href="{{ route('accessibilites.show', $it->id) }}">{{ $it->texte }}</a></li>
                    @endif
                @endforeach
            </ul>
        @endif
    </div>
@endsection

