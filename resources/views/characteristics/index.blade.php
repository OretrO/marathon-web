@extends('components.layout.app')

@section('contenu')
    <div class="characteristics-page">
        <div class="characteristics-header animate-fade-in-up">
            <h1>
                @if($type === 'rythme')
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 12px; color: var(--accent-orange);">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Rythmes
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 12px; color: var(--accent-orange);">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
                        <line x1="9" y1="9" x2="9.01" y2="9"></line>
                        <line x1="15" y1="9" x2="15.01" y2="9"></line>
                    </svg>
                    Accessibilités
                @endif
            </h1>
        </div>

        @if(count($items) === 0)
            <div class="bb-empty-state animate-fade-in-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="bb-empty-state__icon">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                    <line x1="7" y1="7" x2="7.01" y2="7"></line>
                </svg>
                <h3 class="bb-empty-state__title">Aucune étiquette disponible</h3>
            </div>
        @else
            <div class="characteristics-grid animate-fade-in-up delay-100">
                @foreach($items as $it)
                    @if($type === 'rythme')
                        <a href="{{ route('rythmes.show', $it->id) }}" class="characteristic-card">
                            <div class="characteristic-card__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <span class="characteristic-card__text">{{ $it->texte }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="characteristic-card__arrow">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('accessibilites.show', $it->id) }}" class="characteristic-card">
                            <div class="characteristic-card__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
                                    <line x1="9" y1="9" x2="9.01" y2="9"></line>
                                    <line x1="15" y1="9" x2="15.01" y2="9"></line>
                                </svg>
                            </div>
                            <span class="characteristic-card__text">{{ $it->texte }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="characteristic-card__arrow">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .characteristics-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: var(--spacing-xl, 2rem);
        }

        .characteristics-header {
            margin-bottom: var(--spacing-xl, 2rem);
            padding-bottom: var(--spacing-md, 1rem);
            border-bottom: 2px solid var(--accent-orange, #ff6b35);
        }

        .characteristics-header h1 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 2rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .characteristics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: var(--spacing-md, 1rem);
        }

        .characteristic-card {
            display: flex;
            align-items: center;
            gap: var(--spacing-md, 1rem);
            padding: var(--spacing-md, 1rem) var(--spacing-lg, 1.5rem);
            background: var(--dark-elevated, #0f2744);
            border: 1px solid var(--dark-border, #1e3a5f);
            border-radius: var(--radius-md, 8px);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .characteristic-card:hover {
            border-color: var(--accent-orange, #ff6b35);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        .characteristic-card__icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blues-primary, #1a4480), var(--blues-light, #3b82f6));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .characteristic-card__icon svg {
            color: white;
        }

        .characteristic-card__text {
            flex: 1;
            font-family: var(--font-display, 'Oswald'), sans-serif;
            font-size: 1.1rem;
            color: var(--text-primary, #f0f6fc);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .characteristic-card__arrow {
            color: var(--text-muted, #6e7681);
            transition: all 0.3s ease;
        }

        .characteristic-card:hover .characteristic-card__arrow {
            color: var(--accent-orange, #ff6b35);
            transform: translateX(4px);
        }

        .delay-100 { animation-delay: 0.1s; }

        @media (max-width: 768px) {
            .characteristics-page {
                padding: var(--spacing-md, 1rem);
            }

            .characteristics-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

