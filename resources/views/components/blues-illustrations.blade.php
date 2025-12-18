{{-- ===================================================================
   COMPOSANT D'ILLUSTRATIONS BLUES
   SVG illustratifs pour le thème Blues (saxophone, guitare, notes)
   =================================================================== --}}

{{-- Saxophone stylisé --}}
<svg class="blues-illustration blues-saxophone" style="display: none;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
    <defs>
        <linearGradient id="saxGradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#016ad2;stop-opacity:1" />
            <stop offset="50%" style="stop-color:#2a1aa6;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#f9a93c;stop-opacity:1" />
        </linearGradient>
    </defs>
    <!-- Corps du saxophone -->
    <path d="M 50 80 Q 60 60 80 50 Q 100 45 120 50 Q 140 60 150 80 L 150 120 Q 140 140 120 150 Q 100 155 80 150 Q 60 140 50 120 Z" 
          fill="url(#saxGradient)" 
          stroke="#f9a93c" 
          stroke-width="2" 
          opacity="0.8"/>
    <!-- Clés -->
    <circle cx="90" cy="70" r="8" fill="#f9a93c" opacity="0.6"/>
    <circle cx="110" cy="75" r="6" fill="#f9a93c" opacity="0.6"/>
    <circle cx="100" cy="90" r="7" fill="#f9a93c" opacity="0.6"/>
    <!-- Pavillon -->
    <path d="M 50 100 Q 40 110 35 130 Q 30 150 40 160" 
          fill="none" 
          stroke="url(#saxGradient)" 
          stroke-width="3" 
          opacity="0.7"/>
</svg>

{{-- Guitare stylisée --}}
<svg class="blues-illustration blues-guitar" style="display: none;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
    <defs>
        <linearGradient id="guitarGradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#016ad2;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#f9a93c;stop-opacity:1" />
        </linearGradient>
    </defs>
    <!-- Corps de la guitare -->
    <ellipse cx="100" cy="120" rx="50" ry="35" 
             fill="url(#guitarGradient)" 
             stroke="#f9a93c" 
             stroke-width="2" 
             opacity="0.8"/>
    <!-- Manche -->
    <rect x="95" y="40" width="10" height="80" 
          fill="url(#guitarGradient)" 
          stroke="#2a1aa6" 
          stroke-width="1" 
          opacity="0.7"/>
    <!-- Tête -->
    <rect x="90" y="20" width="20" height="25" 
          fill="#2a1aa6" 
          opacity="0.6"/>
    <!-- Cordes -->
    <line x1="100" y1="40" x2="100" y2="120" stroke="#f9a93c" stroke-width="1" opacity="0.5"/>
    <line x1="95" y1="50" x2="95" y2="120" stroke="#f9a93c" stroke-width="1" opacity="0.5"/>
    <line x1="105" y1="50" x2="105" y2="120" stroke="#f9a93c" stroke-width="1" opacity="0.5"/>
    <!-- Rosace -->
    <circle cx="100" cy="120" r="15" fill="none" stroke="#f9a93c" stroke-width="1" opacity="0.4"/>
</svg>

{{-- Notes musicales --}}
<svg class="blues-illustration blues-notes" style="display: none;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
    <defs>
        <linearGradient id="notesGradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#f9a93c;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#016ad2;stop-opacity:1" />
        </linearGradient>
    </defs>
    <!-- Note 1 -->
    <ellipse cx="50" cy="60" rx="8" ry="12" fill="url(#notesGradient)" opacity="0.8"/>
    <line x1="58" y1="60" x2="58" y2="100" stroke="url(#notesGradient)" stroke-width="3" opacity="0.8"/>
    
    <!-- Note 2 -->
    <ellipse cx="100" cy="80" rx="8" ry="12" fill="url(#notesGradient)" opacity="0.8"/>
    <line x1="108" y1="80" x2="108" y2="120" stroke="url(#notesGradient)" stroke-width="3" opacity="0.8"/>
    
    <!-- Note 3 -->
    <ellipse cx="150" cy="50" rx="8" ry="12" fill="url(#notesGradient)" opacity="0.8"/>
    <line x1="158" y1="50" x2="158" y2="90" stroke="url(#notesGradient)" stroke-width="3" opacity="0.8"/>
    
    <!-- Portée -->
    <line x1="30" y1="140" x2="170" y2="140" stroke="#f9a93c" stroke-width="1" opacity="0.3"/>
    <line x1="30" y1="150" x2="170" y2="150" stroke="#f9a93c" stroke-width="1" opacity="0.3"/>
    <line x1="30" y1="160" x2="170" y2="160" stroke="#f9a93c" stroke-width="1" opacity="0.3"/>
    <line x1="30" y1="170" x2="170" y2="170" stroke="#f9a93c" stroke-width="1" opacity="0.3"/>
    <line x1="30" y1="180" x2="170" y2="180" stroke="#f9a93c" stroke-width="1" opacity="0.3"/>
</svg>

{{-- Styles pour les illustrations --}}
<style>
    .blues-illustration {
        width: 100%;
        height: auto;
        max-width: 200px;
        animation: float 6s ease-in-out infinite;
        filter: drop-shadow(0 0 10px rgba(249, 169, 60, 0.3));
    }

    .blues-saxophone {
        animation-delay: 0s;
    }

    .blues-guitar {
        animation-delay: 2s;
    }

    .blues-notes {
        animation-delay: 4s;
    }

    /* Utilisation dans les placeholders d'images */
    .article-card-image-placeholder .blues-illustration,
    .welcome-section .blues-illustration {
        display: block;
        margin: 0 auto;
        opacity: 0.6;
    }
</style>
