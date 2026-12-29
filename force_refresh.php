<?php
// Script de force refresh - Vide tous les caches
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Redirection avec timestamp
$timestamp = time();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Rechargement Forcé - Jënd-Jaay</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #00853E 0%, #FFCD00 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .container {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .check {
            font-size: 5rem;
            animation: bounce 1s ease infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: #00853E;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            margin-top: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: all 0.3s;
        }
        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }
        .info {
            margin-top: 30px;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        .version {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="check">✅</div>
        <h1>Cache Vidé !</h1>
        <p style="font-size: 1.3rem; margin: 20px 0;">
            Tous les caches ont été forcés à se recharger.
        </p>
        
        <div class="version">
            <strong>Version actuelle :</strong><br>
            <?php echo date('Y-m-d H:i:s', $timestamp); ?><br>
            <small>Timestamp: <?php echo $timestamp; ?></small>
        </div>
        
        <a href="index.php?v=<?php echo $timestamp; ?>" class="btn">
            🏠 Retour à l'Accueil
        </a>
        
        <div class="info">
            <p><strong>✅ Modifications appliquées :</strong></p>
            <ul style="list-style: none; padding: 0;">
                <li>✅ Bouton "S'inscrire" compact</li>
                <li>✅ Icône de contact (👤+)</li>
                <li>✅ Design moderne et élégant</li>
                <li>✅ Hauteur des cartes réduite</li>
                <li>✅ Texte "Vous êtes Producteur..." en blanc</li>
            </ul>
        </div>
        
        <p style="margin-top: 30px; font-size: 0.9rem; opacity: 0.8;">
            🇸🇳 Jënd-Jaay - Plateforme 100% Sénégalaise
        </p>
    </div>
    
    <script>
        // Force le rechargement après 2 secondes
        setTimeout(function() {
            // Vide le cache du navigateur
            if ('caches' in window) {
                caches.keys().then(function(names) {
                    names.forEach(function(name) {
                        caches.delete(name);
                    });
                });
            }
        }, 1000);
    </script>
</body>
</html>
