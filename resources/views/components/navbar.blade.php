<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-brand">
            <a href="{{ route('accueil') }}" class="navbar-logo">Marathon</a>
        </div>

        <div class="navbar-menu">
            <a href="{{ route('accueil') }}" class="navbar-link">Accueil</a>
            <a href="{{ route('test-vite') }}" class="navbar-link">Test Vite</a>


            @auth
                <div class="navbar-user">
                    <span class="navbar-username">{{ Auth::user()->name }}</span>
                    <form action="/logout" method="post" style="display: inline;">
                        @csrf
                        <button type="submit" class="navbar-link navbar-logout" style="background: none; border: none; padding: 8px 16px; cursor: pointer;">Déconnexion</button>
                    </form>
                </div>
            @else
                <div class="navbar-auth">
                    <a href="/login" class="navbar-link">Connexion</a>
                    <a href="/register" class="navbar-link navbar-register">Inscription</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

