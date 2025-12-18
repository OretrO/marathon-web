@php
use Illuminate\Support\Facades\Schema;
use App\Models\Rythme;
use App\Models\Accessibilite;
use App\Models\Conclusion;
$rythmes = collect();
$accessibilites = collect();
$conclusions = collect();
if (Schema::hasTable('rythmes')) {
    $rythmes = Rythme::orderBy('texte')->get();
}
if (Schema::hasTable('accessibilites')) {
    $accessibilites = Accessibilite::orderBy('texte')->get();
}
if (Schema::hasTable('conclusions')) {
    $conclusions = Conclusion::orderBy('texte')->get();
}
@endphp

<nav class="characteristics-menu">
    <!-- Dropdown Rythmes -->
    <div class="characteristics-group" id="rythmes-dropdown">
        <div class="characteristics-label" onclick="toggleDropdown('rythmes-dropdown')">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polygon points="10 8 16 12 10 16 10 8"></polygon>
            </svg>
            <strong>Rythmes</strong>
        </div>
        <ul>
            @forelse($rythmes as $r)
                <li>
                    <a href="{{ route('rythmes.show', $r->id) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="5.5" cy="17.5" r="2.5"/>
                            <circle cx="17.5" cy="15.5" r="2.5"/>
                            <path d="M8 17V5l12-2v12"/>
                        </svg>
                        {{ $r->texte }}
                    </a>
                </li>
            @empty
                <li class="empty-state">Aucun rythme disponible</li>
            @endforelse
        </ul>
    </div>

    <!-- Dropdown Accessibilités -->
    <div class="characteristics-group" id="accessibilites-dropdown">
        <div class="characteristics-label" onclick="toggleDropdown('accessibilites-dropdown')">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <strong>Accessibilités</strong>
        </div>
        <ul>
            @forelse($accessibilites as $a)
                <li>
                    <a href="{{ route('accessibilites.show', $a->id) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        {{ $a->texte }}
                    </a>
                </li>
            @empty
                <li class="empty-state">Aucune accessibilité disponible</li>
            @endforelse
        </ul>
    </div>

    <!-- Dropdown Conclusions -->
    <div class="characteristics-group" id="conclusions-dropdown">
        <div class="characteristics-label" onclick="toggleDropdown('conclusions-dropdown')">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M9 12l2 2 4-4"></path>
            </svg>
            <strong>Conclusions</strong>
        </div>
        <ul>
            @forelse($conclusions as $c)
                <li>
                    <a href="{{ route('conclusions.show', $c->id) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M9 12l2 2 4-4"></path>
                        </svg>
                        {{ $c->texte }}
                    </a>
                </li>
            @empty
                <li class="empty-state">Aucune conclusion disponible</li>
            @endforelse
        </ul>
    </div>
</nav>

<script>
// Toggle pour mobile
function toggleDropdown(id) {
    if (window.innerWidth <= 768) {
        const dropdown = document.getElementById(id);
        dropdown.classList.toggle('active');
    }
}

// Fermer les dropdowns quand on clique ailleurs
document.addEventListener('click', function(e) {
    if (window.innerWidth <= 768) {
        const dropdowns = document.querySelectorAll('.characteristics-group');
        dropdowns.forEach(function(dropdown) {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    }
});
</script>
