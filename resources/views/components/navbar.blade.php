<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-brand">
            <a href="{{ route('accueil') }}" class="navbar-logo">
                <img src="{{ asset('images/logo BB\'s avec typo.png') }}" alt="Blues & Boy's" class="navbar-logo-img">
            </a>
        </div>

        <div class="navbar-menu">
            <a href="{{ route('accueil') }}" class="navbar-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Accueil
            </a>
            <a href="{{ route('articles.index') }}" class="navbar-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                Articles
            </a>

            @auth
                <a href="{{ route('articles.create') }}" class="navbar-link navbar-add-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Ajouter
                </a>

                <a href="{{ route('articles.my') }}" class="navbar-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    Mes articles
                </a>

                {{-- NOUVEAU BOUTON SUGGESTIONS --}}
                <a href="{{ route('home') }}" class="navbar-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 18h6"></path>
                        <path d="M10 22h4"></path>
                        <path d="M12 2v1"></path>
                        <path d="M12 14a4 4 0 0 1-4-4 4.5 4.5 0 0 1 9 0 4 4 0 0 1-4 4z"></path>
                        <path d="M19 11h1"></path>
                        <path d="M4 11h1"></path>
                    </svg>
                    Suggestions
                </a>

                <a href="{{ route('users.show', Auth::user()->id) }}" class="navbar-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Profil
                </a>
            @endauth
        </div>

        <form action="{{ route('articles.index') }}" method="GET" class="navbar-search">
            <button type="submit" class="navbar-search-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>
            <input type="text" name="query" placeholder="Rechercher..." class="navbar-search-input" value="{{ request('query') }}">
        </form>

        @auth
            <div class="navbar-user">
                <img src="{{ Auth::user()->avatar_url ?? asset('images/no-profile-picture.png') }}" alt="Avatar" class="navbar-avatar">
                <span class="navbar-username">
                    {{ Auth::user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="post" style="display: inline;">
                    @csrf
                    <button type="submit" class="navbar-link navbar-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        @else
            <div class="navbar-auth">
                <a href="{{ route('login') }}" class="navbar-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    Connexion
                </a>
                <a href="{{ route('register') }}" class="navbar-link navbar-register">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    Inscription
                </a>
            </div>
        @endauth

        <div class="navbar-menu-icon" id="mobile-menu-toggle">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </div>
    </div>
</nav>

{{-- Garder les styles et le script que tu avais déjà à la fin du fichier --}}

<style>
/* Styles spécifiques navbar */
.navbar-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.3);
    margin-right: 8px;
    vertical-align: middle;
}

.navbar-user {
    display: flex;
    align-items: center;
    gap: 8px;
}

.navbar-add-btn {
    background: var(--accent-orange, #ec510e) !important;
    border-radius: 4px !important;
    padding: 8px 16px !important;
    color: white !important;
}

.navbar-add-btn:hover {
    background: var(--accent-orange, #94340a) !important;
}

@media (max-width: 1024px) {
    .navbar-menu-icon {
        display: flex;
    }
    
    .navbar-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: linear-gradient(180deg, #4060b4 0%, #2818a3 100%);
        flex-direction: column;
        padding: 1rem;
        gap: 0.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    
    .navbar-menu.active {
        display: flex;
    }
    
    .navbar-search {
        order: -1;
        margin-bottom: 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.querySelector('.navbar-menu');
    
    if (toggle && menu) {
        toggle.addEventListener('click', function() {
            menu.classList.toggle('active');
        });
    }
});
</script>
