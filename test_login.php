<?php
/**
 * Script de test de connexion
 */

require_once __DIR__ . '/config/config.php';

$db = new Database();
$pdo = $db->connect();

// Test de connexion
$email = 'admin@marche.local';
$password = 'Admin123!';

// Récupérer l'utilisateur
$stmt = $pdo->prepare("SELECT id, email, password, role FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$test_results = [];

if ($user) {
    $test_results[] = "✅ Utilisateur trouvé : " . $user['email'];
    $test_results[] = "✅ Rôle : " . $user['role'];
    $test_results[] = "✅ Hash dans BD : " . substr($user['password'], 0, 30) . "...";
    
    // Test de vérification du mot de passe
    if (password_verify($password, $user['password'])) {
        $test_results[] = "✅ MOT DE PASSE CORRECT ! La connexion devrait fonctionner.";
    } else {
        $test_results[] = "❌ MOT DE PASSE INCORRECT ! Problème de vérification.";
        
        // Générer un nouveau hash pour debug
        $new_hash = password_hash($password, PASSWORD_BCRYPT);
        $test_results[] = "🔧 Nouveau hash généré : " . substr($new_hash, 0, 30) . "...";
    }
} else {
    $test_results[] = "❌ Utilisateur non trouvé !";
}

// Test des autres comptes
$stmt = $pdo->query("SELECT id, email, role FROM users ORDER BY role");
$all_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connexion - Jënd-Jaay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00853E 0%, #FFCD00 100%);
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            background: white;
        }
        .card-header {
            background: linear-gradient(135deg, #00853E, #006B32);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            padding: 30px;
        }
        .test-result {
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
            font-family: monospace;
        }
        .test-success {
            background: #d4edda;
            border-left: 4px solid #28a745;
        }
        .test-error {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
        }
        .test-info {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
        }
        .credentials {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #00853E;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-header text-center">
                <i class="bi bi-check2-circle" style="font-size: 4rem;"></i>
                <h2 class="mt-3 mb-0">Test de Connexion Admin</h2>
                <p class="mb-0 mt-2 opacity-75">Jënd-Jaay 🇸🇳</p>
            </div>
            <div class="card-body p-4">
                
                <h4 class="mb-3"><i class="bi bi-bug"></i> Résultats du Test</h4>
                
                <?php foreach ($test_results as $result): ?>
                    <?php 
                    $class = 'test-info';
                    if (strpos($result, '✅') !== false) {
                        $class = 'test-success';
                    } elseif (strpos($result, '❌') !== false) {
                        $class = 'test-error';
                    }
                    ?>
                    <div class="test-result <?php echo $class; ?>">
                        <?php echo htmlspecialchars($result); ?>
                    </div>
                <?php endforeach; ?>
                
                <hr class="my-4">
                
                <h4 class="mb-3"><i class="bi bi-key-fill"></i> Identifiants à Utiliser</h4>
                
                <div class="credentials">
                    <h5>Compte Administrateur</h5>
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="150"><strong>Email :</strong></td>
                            <td>
                                <code style="font-size: 1.1rem; background: white; padding: 5px 10px; border-radius: 5px;">admin@marche.local</code>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Mot de passe :</strong></td>
                            <td>
                                <code style="font-size: 1.1rem; background: white; padding: 5px 10px; border-radius: 5px;">Admin123!</code>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Important :</strong> Le mot de passe est sensible à la casse !
                    <ul class="mb-0 mt-2">
                        <li>✅ <strong>A</strong>dmin123! (A majuscule)</li>
                        <li>❌ admin123! (a minuscule)</li>
                        <li>✅ N'oubliez pas le <strong>!</strong> à la fin</li>
                    </ul>
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3"><i class="bi bi-people"></i> Tous les Comptes Disponibles</h5>
                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Mot de passe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_users as $u): ?>
                            <tr>
                                <td><?php echo $u['id']; ?></td>
                                <td><code><?php echo htmlspecialchars($u['email']); ?></code></td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php elseif ($u['role'] === 'vendor'): ?>
                                        <span class="badge bg-warning">Vendeur</span>
                                    <?php else: ?>
                                        <span class="badge bg-info">Client</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code><?php echo $u['role'] === 'admin' ? 'Admin123!' : 'Password123!'; ?></code>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <a href="auth/login.php" class="btn btn-success btn-lg px-5 py-3">
                        <i class="bi bi-box-arrow-in-right"></i> Essayer de Se Connecter Maintenant
                    </a>
                </div>
                
                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-house"></i> Retour à l'Accueil
                    </a>
                </div>
                
            </div>
        </div>
        
        <div class="text-center mt-4 text-white">
            <small>🔐 Test de Connexion | 🇸🇳 Jënd-Jaay | Janvier 2026</small>
        </div>
    </div>
</body>
</html>
