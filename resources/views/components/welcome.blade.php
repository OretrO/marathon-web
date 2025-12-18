<div class="welcome-section">
    <div class="welcome-content">
        <div class="welcome-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="5.5" cy="17.5" r="2.5"/>
                <circle cx="17.5" cy="15.5" r="2.5"/>
                <path d="M8 17V5l12-2v12"/>
                <path d="M8 8l12-2"/>
            </svg>
        </div>
        <div class="welcome-text">
            <h1>Bienvenue sur <span class="highlight">Blues & Boy's</span></h1>
            <p class="welcome-subtitle">Plongez dans l'univers passionnant du Blues</p>
        </div>
    </div>
    <div class="welcome-features">
        <a href="{{ route('articles.index') }}" class="feature" style="text-decoration: none; color: inherit;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
            </svg>
            <span>Articles</span>
        </a>
        <a href="{{ route('wiki') }}" class="feature" style="text-decoration: none; color: inherit;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12h18"></path>
                <path d="M3 6h18"></path>
                <path d="M3 18h18"></path>
                <circle cx="5.5" cy="12" r="1"></circle>
                <circle cx="5.5" cy="6" r="1"></circle>
                <circle cx="5.5" cy="18" r="1"></circle>
            </svg>
            <span>Wiki</span>
        </a>
    </div>
</div>
