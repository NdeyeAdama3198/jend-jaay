<?php
/**
 * Page de connexion dédiée ADMIN
 * Accès direct pour les administrateurs
 */
require_once __DIR__ . '/config/config.php';

// Si déjà connecté en tant qu'admin, rediriger vers dashboard
if (isLoggedIn() && hasRole('admin')) {
    redirect(BASE_URL . 'admin/index.php');
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validation
    if (!verifyCSRFToken($csrf_token)) {
        $_SESSION['error'] = "Token de sécurité invalide.";
    } elseif (empty($email) || empty($password)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    } else {
        try {
            $db = new Database();
            $pdo = $db->connect();
            
            if ($pdo) {
                $userModel = new User($pdo);
                $user = $userModel->login($email, $password);
                
                if ($user && $user['role'] === 'admin') {
                    // Connexion admin réussie
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['success'] = "Bienvenue Administrateur !";
                    redirect(BASE_URL . 'admin/index.php');
                } else {
                    $_SESSION['error'] = "Accès réservé aux administrateurs uniquement.";
                }
            } else {
                $_SESSION['error'] = "Erreur de connexion à la base de données.";
            }
        } catch (Exception $e) {
            error_log("Erreur login admin: " . $e->getMessage());
            $_SESSION['error'] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

$page_title = "Administration - Connexion";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Jënd-Jaay</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #00853E 0%, #00A651 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .admin-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        .admin-header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .admin-icon {
            width: 80px;
            height: 80px;
            background: #00853E;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
        }
        .admin-body {
            padding: 40px 30px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #00853E;
            box-shadow: 0 0 0 0.2rem rgba(0, 133, 62, 0.25);
        }
        .btn-admin {
            background: linear-gradient(135deg, #00853E 0%, #00A651 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 133, 62, 0.4);
            color: white;
        }
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="admin-card">
        <div class="admin-header">
            <div class="admin-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h2 class="mb-2">Administration</h2>
            <p class="mb-0 text-white-50">Jënd-Jaay - Espace sécurisé</p>
        </div>
        
        <div class="admin-body">
            <?php echo displayFlashMessage(); ?>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <div class="mb-4">
                    <label for="email" class="form-label fw-bold">
                        <i class="bi bi-envelope-fill text-success"></i> Email Administrateur
                    </label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="admin@marche.local" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label fw-bold">
                        <i class="bi bi-lock-fill text-success"></i> Mot de passe
                    </label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="••••••••" required>
                </div>
                
                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-admin">
                        <i class="bi bi-shield-check"></i> Accéder au Dashboard
                    </button>
                </div>
            </form>
            
            <div class="text-center">
                <a href="<?php echo BASE_URL; ?>index.php" class="text-decoration-none text-muted">
                    <i class="bi bi-arrow-left"></i> Retour au site
                </a>
            </div>
            
            <hr class="my-4">
            
            <div class="alert alert-info mb-0">
                <small>
                    <i class="bi bi-info-circle"></i> <strong>Compte test:</strong><br>
                    <strong>Email:</strong> admin@marche.local<br>
                    <strong>Password:</strong> Admin123!
                </small>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
