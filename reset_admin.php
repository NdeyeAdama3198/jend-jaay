<?php
/**
 * Script de réinitialisation du mot de passe admin
 */

require_once __DIR__ . '/config/config.php';

$db = new Database();
$pdo = $db->connect();

// Nouveau mot de passe
$new_password = 'Admin123!';
$hashed = password_hash($new_password, PASSWORD_BCRYPT);

// Mettre à jour le mot de passe admin
$stmt = $pdo->prepare("UPDATE users SET password = :password WHERE email = 'admin@marche.local'");
$result = $stmt->execute(['password' => $hashed]);

// Vérifier tous les comptes
$stmt = $pdo->query("SELECT id, email, role FROM users ORDER BY role");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin - Jënd-Jaay</title>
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
        .credentials-box {
            background: #f8f9fa;
            border-left: 4px solid #00853E;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .copy-btn {
            cursor: pointer;
            padding: 5px 10px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card" style="max-width: 700px; margin: 0 auto;">
            <div class="card-header text-center">
                <i class="bi bi-shield-check" style="font-size: 4rem;"></i>
                <h2 class="mt-3 mb-0">Réinitialisation Admin</h2>
                <p class="mb-0 mt-2 opacity-75">Jënd-Jaay 🇸🇳</p>
            </div>
            <div class="card-body p-4">
                
                <?php if ($result): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <strong>Mot de passe réinitialisé avec succès !</strong>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle-fill"></i>
                        <strong>Erreur lors de la réinitialisation !</strong>
                    </div>
                <?php endif; ?>
                
                <h4 class="mb-3"><i class="bi bi-person-badge"></i> Compte Administrateur</h4>
                
                <div class="credentials-box">
                    <div class="row">
                        <div class="col-md-4">
                            <strong><i class="bi bi-envelope"></i> Email :</strong>
                        </div>
                        <div class="col-md-8">
                            <code style="font-size: 1.1rem;">admin@marche.local</code>
                            <button class="btn btn-sm btn-outline-secondary copy-btn ms-2" onclick="copyText('admin@marche.local')">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <strong><i class="bi bi-key"></i> Mot de passe :</strong>
                        </div>
                        <div class="col-md-8">
                            <code style="font-size: 1.1rem;">Admin123!</code>
                            <button class="btn btn-sm btn-outline-secondary copy-btn ms-2" onclick="copyText('Admin123!')">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3"><i class="bi bi-people"></i> Tous les Comptes</h5>
                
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
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><code><?php echo htmlspecialchars($user['email']); ?></code></td>
                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php elseif ($user['role'] === 'vendor'): ?>
                                        <span class="badge bg-warning">Vendeur</span>
                                    <?php else: ?>
                                        <span class="badge bg-info">Client</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <code>Admin123!</code>
                                    <?php else: ?>
                                        <code>Password123!</code>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle"></i>
                    <strong>Note :</strong> Tous les mots de passe ont été réinitialisés :
                    <ul class="mb-0 mt-2">
                        <li><strong>Admin</strong> : Admin123!</li>
                        <li><strong>Vendeurs et Clients</strong> : Password123!</li>
                    </ul>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <a href="auth/login.php" class="btn btn-success btn-lg">
                        <i class="bi bi-box-arrow-in-right"></i> Se Connecter
                    </a>
                    <a href="index.php" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-house"></i> Accueil
                    </a>
                </div>
                
            </div>
        </div>
        
        <div class="text-center mt-4 text-white">
            <small>🔒 Sécurisé | 🇸🇳 Jënd-Jaay | Janvier 2026</small>
        </div>
    </div>
    
    <script>
        function copyText(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('✅ Copié : ' + text);
            });
        }
    </script>
</body>
</html>
