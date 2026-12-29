<?php
/**
 * Script pour réinitialiser les mots de passe des comptes de test
 */

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Réinitialisation des Mots de Passe</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
    <div class='row justify-content-center'>
        <div class='col-md-8'>
            <div class='card shadow'>
                <div class='card-header bg-success text-white'>
                    <h3 class='mb-0'><i class='bi bi-key'></i> Réinitialisation des Mots de Passe</h3>
                </div>
                <div class='card-body'>";

require_once __DIR__ . '/config/config.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Impossible de se connecter à la base de données");
    }
    
    echo "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Connecté à la base de données</div>";
    
    // Comptes à réinitialiser
    $comptes = [
        [
            'email' => 'admin@marche.local',
            'password' => 'Admin123!',
            'role' => 'admin',
            'icon' => 'shield-lock',
            'color' => 'danger'
        ],
        [
            'email' => 'vendeur1@marche.local',
            'password' => 'Password123!',
            'role' => 'vendor',
            'icon' => 'shop',
            'color' => 'primary'
        ],
        [
            'email' => 'client1@marche.local',
            'password' => 'Password123!',
            'role' => 'customer',
            'icon' => 'cart',
            'color' => 'success'
        ]
    ];
    
    echo "<h5 class='mt-4'>Réinitialisation des mots de passe...</h5>";
    
    foreach ($comptes as $compte) {
        // Vérifier si le compte existe
        $stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE email = ?");
        $stmt->execute([$compte['email']]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Réinitialiser le mot de passe
            $hashedPassword = password_hash($compte['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->execute([$hashedPassword, $compte['email']]);
            
            echo "<div class='alert alert-{$compte['color']} d-flex align-items-center'>
                    <i class='bi bi-{$compte['icon']} fs-3 me-3'></i>
                    <div>
                        <strong>{$compte['role']}</strong><br>
                        Email: <code>{$compte['email']}</code><br>
                        Mot de passe: <code>{$compte['password']}</code>
                    </div>
                  </div>";
        } else {
            echo "<div class='alert alert-warning'>
                    <i class='bi bi-exclamation-triangle'></i> 
                    Compte non trouvé: {$compte['email']}
                  </div>";
        }
    }
    
    echo "<hr class='my-4'>";
    echo "<h5><i class='bi bi-info-circle'></i> Instructions de Connexion</h5>";
    
    echo "<div class='card mb-3 border-danger'>
            <div class='card-body'>
                <h6 class='card-title'><i class='bi bi-shield-lock text-danger'></i> Compte Admin</h6>
                <p class='mb-1'><strong>Email:</strong> <code>admin@marche.local</code></p>
                <p class='mb-1'><strong>Mot de passe:</strong> <code>Admin123!</code></p>
                <a href='auth/login.php' class='btn btn-sm btn-danger mt-2'>
                    <i class='bi bi-box-arrow-in-right'></i> Se connecter
                </a>
            </div>
          </div>";
    
    echo "<div class='card mb-3 border-primary'>
            <div class='card-body'>
                <h6 class='card-title'><i class='bi bi-shop text-primary'></i> Compte Vendeur</h6>
                <p class='mb-1'><strong>Email:</strong> <code>vendeur1@marche.local</code></p>
                <p class='mb-1'><strong>Mot de passe:</strong> <code>Password123!</code></p>
                <a href='auth/login.php' class='btn btn-sm btn-primary mt-2'>
                    <i class='bi bi-box-arrow-in-right'></i> Se connecter
                </a>
            </div>
          </div>";
    
    echo "<div class='card mb-3 border-success'>
            <div class='card-body'>
                <h6 class='card-title'><i class='bi bi-cart text-success'></i> Compte Client</h6>
                <p class='mb-1'><strong>Email:</strong> <code>client1@marche.local</code></p>
                <p class='mb-1'><strong>Mot de passe:</strong> <code>Password123!</code></p>
                <a href='auth/login.php' class='btn btn-sm btn-success mt-2'>
                    <i class='bi bi-box-arrow-in-right'></i> Se connecter
                </a>
            </div>
          </div>";
    
    echo "<div class='alert alert-info mt-4'>
            <h6><i class='bi bi-lightbulb'></i> Conseils</h6>
            <ul class='mb-0'>
                <li>Copiez-collez exactement l'email et le mot de passe</li>
                <li>Le <code>!</code> à la fin est obligatoire</li>
                <li>Respectez les majuscules et minuscules</li>
                <li>Si ça ne marche pas, actualisez cette page</li>
            </ul>
          </div>";
    
    echo "<div class='d-grid gap-2 mt-4'>
            <a href='index.php' class='btn btn-success btn-lg'>
                <i class='bi bi-house'></i> Retour à l'Accueil
            </a>
          </div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>
            <i class='bi bi-x-circle'></i> <strong>Erreur:</strong> " . htmlspecialchars($e->getMessage()) . "
          </div>";
    echo "<div class='alert alert-warning'>
            <i class='bi bi-exclamation-triangle'></i> Vérifiez que MAMP est démarré !
          </div>";
}

echo "            </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>";

