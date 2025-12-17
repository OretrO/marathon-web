@extends('components.layout.app')

@section('contenu')
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="5.5" cy="17.5" r="2.5"/>
                        <circle cx="17.5" cy="15.5" r="2.5"/>
                        <path d="M8 17V5l12-2v12"/>
                    </svg>
                </div>
                <h1>Connexion</h1>
                <p>Retrouvez votre univers Blues</p>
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

            <form action="{{ route('login') }}" method="post" class="auth-form" autocomplete="off">
                @csrf

                <div class="form-group">
                    <label for="email">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        Email
                    </label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com" value="{{ old('email') }}" autocomplete="off"/>
                </div>

                <div class="form-group">
                    <label for="password">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Mot de passe
                    </label>
                    <input type="password" id="password" name="password" required placeholder="••••••••" autocomplete="new-password"/>
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox" id="remember" name="remember"/>
                    <label for="remember">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    Connexion
                </button>
            </form>

            <div class="auth-footer">
                <p>Pas encore de compte ? <a href="{{ route('register') }}">Créez un compte</a></p>
            </div>

            <!-- Décoration musicale -->
            <div class="auth-decoration">
                <span class="note">♪</span>
                <span class="note">♫</span>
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
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            position: relative;
        }

        .auth-header {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .auth-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            margin-bottom: 1rem;
        }

        .auth-icon svg {
            color: #ffab40;
        }

        .auth-header h1 {
            font-family: 'Playfair Display', Georgia, serif;
            margin: 0 0 0.5rem 0;
            font-size: 1.8rem;
        }

        .auth-header p {
            margin: 0;
            opacity: 0.8;
            font-size: 0.95rem;
        }

        .error-messages {
            display: flex;
            gap: 0.75rem;
            background: linear-gradient(135deg, #ffebee 0%, #fff5f5 100%);
            color: #c62828;
            padding: 1rem 1.5rem;
            margin: 1.5rem 1.5rem 0;
            border-radius: 12px;
            border: 1px solid #ef9a9a;
        }

        .error-messages svg {
            flex-shrink: 0;
            margin-top: 2px;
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
            color: #424242;
        }

        .form-group label svg {
            color: #e65100;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            padding: 0.875rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.25s ease;
            background: #fafafa;
        }

        .form-group input[type="text"]:focus,
        .form-group input[type="email"]:focus,
        .form-group input[type="password"]:focus {
            outline: none;
            border-color: #3949ab;
            background: white;
            box-shadow: 0 0 0 4px rgba(57, 73, 171, 0.1);
        }

        .form-group input::placeholder {
            color: #9e9e9e;
        }

        .form-group.checkbox {
            flex-direction: row;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group.checkbox input {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: #e65100;
            cursor: pointer;
        }

        .form-group.checkbox label {
            margin-bottom: 0;
            font-weight: 400;
            cursor: pointer;
        }

        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #e65100 0%, #ff6d00 100%);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 15px rgba(230, 81, 0, 0.35);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(230, 81, 0, 0.45);
        }

        .auth-footer {
            text-align: center;
            padding: 1.5rem 2rem 2rem;
            border-top: 1px solid #e0e0e0;
        }

        .auth-footer p {
            margin: 0;
            color: #757575;
        }

        .auth-footer a {
            color: #3949ab;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .auth-footer a:hover {
            color: #e65100;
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
            font-size: 2rem;
            opacity: 0.05;
            color: #1a237e;
        }

        .auth-decoration .note:nth-child(1) {
            top: 30%;
            right: 10%;
            animation: float 4s ease-in-out infinite;
        }

        .auth-decoration .note:nth-child(2) {
            bottom: 20%;
            left: 8%;
            animation: float 4s ease-in-out infinite 1s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(10deg); }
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