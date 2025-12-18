@extends('components.layout.app')

@section('contenu')
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                </div>
                <h1>Créer un compte</h1>
                <p>Rejoignez la communauté Blues</p>
            </div>

            @if ($errors->any())
                <div class="error-messages">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('register') }}" method="post" class="auth-form" autocomplete="off">
                @csrf

                <div class="form-group">
                    <label for="name">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Nom
                    </label>
                    <input type="text" id="name" name="name" required placeholder="Votre nom" value="{{ old('name') }}"/>
                </div>

                <div class="form-group">
                    <label for="email">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        Email
                    </label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com" value="{{ old('email') }}"/>
                </div>

                <div class="form-group">
                    <label for="password">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Mot de passe
                    </label>
                    <input type="password" id="password" name="password" required placeholder="••••••••"/>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        Confirmer le mot de passe
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••"/>
                </div>

                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    Créer mon compte
                </button>
            </form>

            <div class="auth-footer">
                <p>Déjà un compte ? <a href="{{ route('login') }}">Connectez-vous</a></p>
            </div>

            <!-- Décoration musicale SVG -->
            <div class="auth-decoration">
                <svg class="note note-1" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="5.5" cy="17.5" r="2.5"/>
                    <circle cx="17.5" cy="15.5" r="2.5"/>
                    <path d="M8 17V5l12-2v12"/>
                </svg>
                <svg class="note note-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18V5l12-2v13"/>
                    <circle cx="6" cy="18" r="3"/>
                    <circle cx="18" cy="16" r="3"/>
                </svg>
                <svg class="note note-3" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="5.5" cy="17.5" r="2.5"/>
                    <path d="M8 17V5l12-2v12"/>
                </svg>
            </div>
        </div>
    </div>

    <style>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
            padding: 2rem 1rem;
        }

        .auth-card {
            background: linear-gradient(145deg, var(--dark-elevated, #0f2744) 0%, var(--blues-deep, #0f2744) 100%);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 40px rgba(37, 99, 235, 0.1);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(59, 130, 246, 0.2);
            animation: fadeInUp 0.5s ease-out;
        }

        .auth-header {
            background: linear-gradient(135deg, var(--blues-dark, #0a1628) 0%, var(--blues-primary, #1a4480) 100%);
            color: var(--text-primary, #f0f6fc);
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
        }

        .auth-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-orange, #ff6b35), var(--accent-orange-light, #ff8c5a));
        }

        .auth-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--blues-medium, #2563eb) 0%, var(--blues-light, #3b82f6) 100%);
            border-radius: 50%;
            margin-bottom: 1rem;
            box-shadow: 0 0 30px rgba(37, 99, 235, 0.4);
            animation: pulse-glow 2s ease-in-out infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(37, 99, 235, 0.4); }
            50% { box-shadow: 0 0 40px rgba(37, 99, 235, 0.6); }
        }

        .auth-icon svg {
            color: var(--accent-orange, #ff6b35);
        }

        .auth-header h1 {
            font-family: var(--font-display, 'Oswald'), sans-serif;
            margin: 0 0 0.5rem 0;
            font-size: 1.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .auth-header p {
            margin: 0;
            opacity: 0.8;
            font-size: 0.95rem;
            color: var(--text-secondary, #8b949e);
        }

        .error-messages {
            display: flex;
            gap: 0.75rem;
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            padding: 1rem 1.5rem;
            margin: 1.5rem 1.5rem 0;
            border-radius: 12px;
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-left: 4px solid #ef4444;
        }

        .error-messages svg {
            flex-shrink: 0;
            margin-top: 2px;
            color: #ef4444;
        }

        .error-messages p {
            margin: 0.25rem 0;
            font-size: 0.9rem;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            padding: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-secondary, #8b949e);
        }

        .form-group label svg {
            color: var(--accent-orange, #ff6b35);
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            padding: 0.875rem 1rem;
            border: 2px solid var(--dark-border, #1e3a5f);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--dark-bg, #030712);
            color: var(--text-primary, #f0f6fc);
        }

        .form-group input[type="text"]:focus,
        .form-group input[type="email"]:focus,
        .form-group input[type="password"]:focus {
            outline: none;
            border-color: var(--accent-orange, #ff6b35);
            background: var(--dark-surface, #0a1628);
            box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.15);
        }

        .form-group input::placeholder {
            color: var(--text-muted, #6e7681);
        }

        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--accent-orange, #ff6b35) 0%, var(--accent-orange-light, #ff8c5a) 100%);
            color: var(--dark-bg, #030712);
            padding: 1rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            font-family: var(--font-display, 'Oswald'), sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.35);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 53, 0.45);
        }

        .auth-footer {
            text-align: center;
            padding: 1.5rem 2rem 2rem;
            border-top: 1px solid var(--dark-border, #1e3a5f);
        }

        .auth-footer p {
            margin: 0;
            color: var(--text-muted, #6e7681);
        }

        .auth-footer a {
            color: var(--blues-bright, #60a5fa);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .auth-footer a:hover {
            color: var(--accent-orange, #ff6b35);
        }

        /* Décoration musicale */
        .auth-decoration {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .auth-decoration .note {
            position: absolute;
            opacity: 0.08;
            color: var(--blues-light, #3b82f6);
        }

        .auth-decoration .note-1 {
            top: 35%;
            right: 8%;
            animation: float 4s ease-in-out infinite;
        }

        .auth-decoration .note-2 {
            bottom: 25%;
            left: 6%;
            animation: float 4s ease-in-out infinite 1s;
        }

        .auth-decoration .note-3 {
            bottom: 40%;
            right: 12%;
            animation: float 4s ease-in-out infinite 2s;
            color: var(--accent-orange, #ff6b35);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(10deg); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .auth-card {
                margin: 0 1rem;
            }

            .auth-header {
                padding: 2rem 1.5rem;
            }

            .auth-form {
                padding: 1.5rem;
            }
        }
    </style>
@endsection
