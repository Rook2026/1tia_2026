<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
            background-color: #2c3e50;
            color: white;
            overflow: hidden;
        }

        .coming-soon-container {
            text-align: center;
            animation: fadeIn 2s ease-in-out;
        }

        h1 {
            font-size: 50px;
            margin: 20px;
            animation: bounce 2s infinite;
        }

        p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeIn 2s ease-in-out 2s forwards;
        }

        .countdown {
            font-size: 30px;
            margin-top: 30px;
            letter-spacing: 2px;
            font-weight: bold;
            opacity: 0;
            animation: fadeIn 2s ease-in-out 3s forwards;
        }

        .icon {
            font-size: 100px;
            animation: pulse 1.5s infinite;
        }

        @keyframes bounce {
            0% { transform: translateY(0); }
            25% { transform: translateY(-20px); }
            50% { transform: translateY(0); }
            75% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="coming-soon-container">
        <i class="icon">🚀</i>
        <h1>COMING SOON!</h1>
        <p>Nous travaillons dur pour vous offrir une expérience incroyable.</p>
        <div class="countdown" id="countdown"></div>
    </div>

    <script>
        // Fonction de comptage à rebours
        function updateCountdown() {
            const targetDate = new Date("2025-03-01T00:00:00").getTime();
            const now = new Date().getTime();
            const distance = targetDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const countdownElement = document.getElementById("countdown");
            countdownElement.innerHTML = `${days}:${hours}:${minutes}:${seconds}`;

            if (distance < 0) {
                clearInterval(interval);
                countdownElement.innerHTML = "Le site est lancé!";
            }
        }

        // Mise à jour du compte à rebours toutes les secondes
        const interval = setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
</body>
</html>

