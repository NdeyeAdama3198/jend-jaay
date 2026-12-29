<?php
/**
 * Page d'inscription vendeur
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
    $business_name = cleanInput($_POST['business_name'] ?? '');
    $description = cleanInput($_POST['description'] ?? '');
    $phone = cleanInput($_POST['phone'] ?? '');
    $address = cleanInput($_POST['address'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validation
    if (!verifyCSRFToken($csrf_token)) {
        $_SESSION['error'] = "Token de sécurité invalide.";
    } elseif (empty($email) || empty($password) || empty($confirm_password) || empty($business_name) || empty($phone) || empty($address)) {
        $_SESSION['error'] = "Tous les champs obligatoires doivent être remplis.";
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
                $vendorModel = new Vendor($pdo);
                
                // Vérifier si l'email existe déjà
                if ($userModel->emailExists($email)) {
                    $_SESSION['error'] = "Cet email est déjà utilisé.";
                } else {
                    // Créer l'utilisateur
                    $user_id = $userModel->register($email, $password, 'vendor');
                    
                    if ($user_id) {
                        // Créer le profil vendeur
                        $vendor_data = [
                            'business_name' => $business_name,
                            'description' => $description,
                            'phone' => $phone,
                            'address' => $address
                        ];
                        
                        $vendor_id = $vendorModel->create($user_id, $vendor_data);
                        
                        if ($vendor_id) {
                            $_SESSION['success'] = "Inscription réussie ! Votre compte est en attente d'approbation par un administrateur. Vous recevrez un email lorsque votre compte sera activé.";
                            redirect(BASE_URL . 'auth/login.php');
                        } else {
                            // Supprimer l'utilisateur si la création du profil vendeur échoue
                            $userModel->delete($user_id);
                            $_SESSION['error'] = "Erreur lors de la création du profil vendeur.";
                        }
                    } else {
                        $_SESSION['error'] = "Erreur lors de l'inscription.";
                    }
                }
            } else {
                $_SESSION['error'] = "Erreur de connexion à la base de données.";
            }
        } catch (Exception $e) {
            error_log("Erreur vendor_register: " . $e->getMessage());
            $_SESSION['error'] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

$page_title = "Inscription Vendeur";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
                <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-shop text-success" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Devenir Vendeur</h2>
                        <p class="text-muted">Rejoignez Jënd-Jaay et vendez vos produits au Sénégal 🇸🇳</p>
                    </div>
                    
                    <?php echo displayFlashMessage(); ?>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>Information :</strong> Votre compte devra être approuvé par un administrateur avant que vous puissiez commencer à vendre.
                    </div>
                    
                    <form method="POST" action="" id="vendorRegisterForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <h5 class="mb-3"><i class="bi bi-person"></i> Informations de connexion</h5>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i> Email *
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="votre@email.com" required
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Mot de passe *
                                </label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="••••••••" required>
                                <div class="form-text">Min. 8 caractères</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">
                                    <i class="bi bi-lock-fill"></i> Confirmer *
                                </label>
                                <input type="password" class="form-control" id="confirm_password" 
                                       name="confirm_password" placeholder="••••••••" required>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h5 class="mb-3"><i class="bi bi-shop"></i> Informations professionnelles</h5>
                        
                        <div class="mb-3">
                            <label for="business_name" class="form-label">
                                <i class="bi bi-building"></i> Nom de l'entreprise *
                            </label>
                            <input type="text" class="form-control" id="business_name" name="business_name" 
                                   placeholder="Ex: Ferme Bio du Soleil" required
                                   value="<?php echo isset($_POST['business_name']) ? htmlspecialchars($_POST['business_name']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="bi bi-file-text"></i> Description de votre activité
                            </label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" placeholder="Décrivez vos produits et votre activité..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="bi bi-telephone"></i> Téléphone *
                                </label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       placeholder="+221 77 123 45 67" required
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">
                                    <i class="bi bi-geo-alt"></i> Adresse *
                                </label>
                                <input type="text" class="form-control" id="address" name="address" 
                                       placeholder="Plateau, Dakar, Sénégal" required
                                       value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label" for="terms">
                                J'accepte les conditions générales de vente et la politique de commission *
                            </label>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> S'inscrire comme vendeur
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="mb-2">Vous avez déjà un compte ?</p>
                        <a href="login.php" class="btn btn-outline-success me-2">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </a>
                        <a href="register.php" class="btn btn-outline-secondary">
                            <i class="bi bi-person-plus"></i> Inscription client
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('vendorRegisterForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas.');
        return false;
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>




