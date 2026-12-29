<?php
/**
 * Page d'inscription client
 */
require_once __DIR__ . '/../config/config.php';

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    redirect(BASE_URL . 'index.php');
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validation
    if (!verifyCSRFToken($csrf_token)) {
        $_SESSION['error'] = "Token de sécurité invalide.";
    } elseif (empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    } elseif (!validateEmail($email)) {
        $_SESSION['error'] = "Format d'email invalide.";
    } elseif (!validatePassword($password)) {
        $_SESSION['error'] = "Le mot de passe doit contenir au moins 8 caractères, dont une majuscule, une minuscule et un chiffre.";
    } elseif ($password !== $confirm_password) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
    } else {
        try {
            $db = new Database();
            $pdo = $db->connect();
            
            if ($pdo) {
                $userModel = new User($pdo);
                
                // Vérifier si l'email existe déjà
                if ($userModel->emailExists($email)) {
                    $_SESSION['error'] = "Cet email est déjà utilisé.";
                } else {
                    // Créer l'utilisateur
                    $user_id = $userModel->register($email, $password, 'customer');
                    
                    if ($user_id) {
                        $_SESSION['success'] = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                        redirect(BASE_URL . 'auth/login.php');
                    } else {
                        $_SESSION['error'] = "Erreur lors de l'inscription. Veuillez réessayer.";
                    }
                }
            } else {
                $_SESSION['error'] = "Erreur de connexion à la base de données.";
            }
        } catch (Exception $e) {
            error_log("Erreur register: " . $e->getMessage());
            $_SESSION['error'] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

$page_title = "Inscription";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus-fill text-success" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Inscription</h2>
                        <p class="text-muted">Créez votre compte client</p>
                    </div>
                    
                    <?php echo displayFlashMessage(); ?>
                    
                    <form method="POST" action="" id="registerForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i> Email *
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="votre@email.com" required
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            <div class="form-text">Votre adresse email servira d'identifiant.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> Mot de passe *
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="••••••••" required>
                            <div class="form-text">
                                Min. 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">
                                <i class="bi bi-lock-fill"></i> Confirmer le mot de passe *
                            </label>
                            <input type="password" class="form-control" id="confirm_password" 
                                   name="confirm_password" placeholder="••••••••" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label" for="terms">
                                J'accepte les conditions générales d'utilisation *
                            </label>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> S'inscrire
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="mb-2">Vous avez déjà un compte ?</p>
                        <a href="login.php" class="btn btn-outline-success">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </a>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="vendor_register.php" class="text-decoration-none">
                            <i class="bi bi-shop"></i> Vous êtes producteur ? Inscrivez-vous comme vendeur
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validation côté client
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas.');
        return false;
    }
    
    // Validation du mot de passe
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    if (!passwordRegex.test(password)) {
        e.preventDefault();
        alert('Le mot de passe doit contenir au moins 8 caractères, dont une majuscule, une minuscule et un chiffre.');
        return false;
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>




