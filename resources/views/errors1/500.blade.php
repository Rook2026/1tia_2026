<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur 500 - Problème interne du serveur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(145deg, #121d10, #f1faee);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1d3557;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .error-container {
            text-align: center;
            max-width: 600px;
            padding: 2rem;
            background-color: #ffffffd9;
            border-radius: 20px;
            box-shadow: 0 0 40px rgb(1, 28, 0);
            animation: fadeIn 1s ease-out;
        }

        .error-code {
            font-size: 100px;
            font-weight: 700;
            color: #e63946;
        }

        .error-message {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .error-description {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .btn-home {
            display: inline-block;
            padding: 12px 25px;
            font-size: 16px;
            color: white;
            background-color: #1d3557;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .btn-home:hover {
            background-color: #457b9d;
        }

        @keyframes fadeIn {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">500</div>
        <div class="error-message">Oups... Une erreur interne est survenue</div>
        {{-- <div class="error-description">
            Le serveur a rencontré un problème inattendu. <br>
            Nos équipes sont informées et travaillent à sa résolution.
        </div> --}}
        <a href="{{ route('home') }}" class="btn-home">Retour à l’accueil</a>
    </div>

    <script>
        // Optionnel : animation d’erreur ou alerte
        setTimeout(() => {
            console.warn("Erreur 500 détectée !");
        }, 1000);
    </script>
</body>
</html>
