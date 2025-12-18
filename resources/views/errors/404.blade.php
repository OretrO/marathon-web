<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>404 - Page non trouvée | Blues & Boy's</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: 
                linear-gradient(180deg, 
                    #0a1628 0%,
                    #0f2744 30%,
                    #1a4480 60%,
                    #0f2744 90%
                ),
                radial-gradient(ellipse at 20% 20%, rgba(255, 107, 53, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(37, 99, 235, 0.15) 0%, transparent 50%);
            overflow: hidden;
            position: relative;
        }
        
        body::before {
            content: '♪ ♫ ♬ 🎸 🎷 ♪ ♫ ♬';
            position: fixed;
            top: -100px;
            left: 0;
            width: 100%;
            height: calc(100% + 200px);
            font-size: 60px;
            color: rgba(255, 107, 53, 0.08);
            letter-spacing: 200px;
            line-height: 300px;
            animation: floatNotes 40s linear infinite;
            pointer-events: none;
            z-index: 0;
            text-align: center;
        }
        
        @keyframes floatNotes {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-200px) rotate(5deg); }
        }

        .error-container {
            position: relative;
            z-index: 2;
            cursor: pointer;
        }

        .error-container img {
            max-width: 90vw;
            max-height: 90vh;
            height: auto;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <a href="{{ route('accueil') }}" class="error-container">
        <img src="{{ asset('images/404-saxophone.png') }}" alt="Erreur 404 - Retour à l'accueil">
    </a>
</body>
</html>
