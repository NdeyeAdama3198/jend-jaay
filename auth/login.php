<?php
/**
 * Page de connexion
 */
require_once __DIR__ . '/../config/config.php';

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role === 'admin') {
        redirect(BASE_URL . 'admin/index.php');
    } elseif ($role === 'vendor') {
        redirect(BASE_URL . 'vendor/dashboard.php');
    } else {
        redirect(BASE_URL . 'customer/products.php');
    }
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
                
                if ($user) {
                    // Connexion réussie
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['success'] = "Bienvenue " . $user['email'] . " !";
                    
                    // Redirection selon le rôle
                    if ($user['role'] === 'admin') {
                        redirect(BASE_URL . 'admin/index.php');
                    } elseif ($user['role'] === 'vendor') {
                        redirect(BASE_URL . 'vendor/dashboard.php');
                    } else {
                        redirect(BASE_URL . 'customer/products.php');
                    }
                } else {
                    $_SESSION['error'] = "Email ou mot de passe incorrect.";
                }
            } else {
                $_SESSION['error'] = "Erreur de connexion à la base de données.";
            }
        } catch (Exception $e) {
            error_log("Erreur login: " . $e->getMessage());
            $_SESSION['error'] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

$page_title = "Connexion";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-person-circle text-success" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Connexion</h2>
                        <p class="text-muted">Accédez à votre compte</p>
                    </div>
                    
                    <?php echo displayFlashMessage(); ?>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i> Email
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="votre@email.com" required
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> Mot de passe
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="••••••••" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-box-arrow-in-right"></i> Se connecter
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="mb-2">Pas encore de compte ?</p>
                        <a href="register.php" class="btn btn-outline-success">
                            <i class="bi bi-person-plus"></i> Créer un compte
                        </a>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="vendor_register.php" class="text-decoration-none">
                            <i class="bi bi-shop"></i> Devenir vendeur
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Comptes de test pour faciliter les tests -->
            <div class="card mt-3 border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">
                        <i class="bi bi-info-circle"></i> Comptes de test
                    </h6>
                    <small class="text-muted">
                        <strong>Admin:</strong> admin@marche.local / Admin123!<br>
                        <strong>Vendeur:</strong> vendeur1@marche.local / Password123!<br>
                        <strong>Client:</strong> client1@marche.local / Password123!
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




