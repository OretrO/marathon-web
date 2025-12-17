@php
use Illuminate\Support\Facades\Schema;
use App\Models\Rythme;
use App\Models\Accessibilite;
$rythmes = collect();
$accessibilites = collect();
if (Schema::hasTable('rythmes')) {
    $rythmes = Rythme::orderBy('texte')->get();
}
if (Schema::hasTable('accessibilites')) {
    $accessibilites = Accessibilite::orderBy('texte')->get();
}
@endphp

<nav class="characteristics-menu">
    <div>
        <strong>Rythmes</strong>
        <ul>
            @forelse($rythmes as $r)
                <li><a href="{{ route('rythmes.show', $r->id) }}">{{ $r->texte }}</a></li>
            @empty
                <li>Aucun</li>
            @endforelse
        </ul>
    </div>

    <div>
        <strong>Accessibilités</strong>
        <ul>
            @forelse($accessibilites as $a)
                <li><a href="{{ route('accessibilites.show', $a->id) }}">{{ $a->texte }}</a></li>
            @empty
                <li>Aucun</li>
            @endforelse
        </ul>
    </div>
</nav>

