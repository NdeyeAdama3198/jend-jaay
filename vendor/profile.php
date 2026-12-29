<?php
/**
 * Profil Vendeur
 */
require_once __DIR__ . '/../config/config.php';

requireLogin('vendor');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    
    $vendorModel = new Vendor($pdo);
    $vendor = $vendorModel->getByUserId($_SESSION['user_id']);
    
    if (!$vendor) {
        redirect(BASE_URL . 'vendor/dashboard.php');
    }
    
    // Traitement du formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $business_name = cleanInput($_POST['business_name'] ?? '');
        $description = cleanInput($_POST['description'] ?? '');
        $phone = cleanInput($_POST['phone'] ?? '');
        $address = cleanInput($_POST['address'] ?? '');
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (!verifyCSRFToken($csrf_token)) {
            $_SESSION['error'] = "Token de sécurité invalide.";
        } elseif (empty($business_name) || empty($phone) || empty($address)) {
            $_SESSION['error'] = "Tous les champs obligatoires doivent être remplis.";
        } else {
            $data = [
                'business_name' => $business_name,
                'description' => $description,
                'phone' => $phone,
                'address' => $address
            ];
            
            if ($vendorModel->update($vendor['id'], $data)) {
                $_SESSION['success'] = "Profil mis à jour avec succès !";
                $vendor = $vendorModel->getByUserId($_SESSION['user_id']); // Recharger les données
            } else {
                $_SESSION['error'] = "Erreur lors de la mise à jour du profil.";
            }
        }
    }
    
} catch (Exception $e) {
    error_log("Erreur vendor profile: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
    redirect(BASE_URL . 'vendor/dashboard.php');
}

$page_title = "Mon Profil";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-6 mb-4">
                <i class="bi bi-person-circle"></i> Mon Profil Vendeur
            </h1>
            
            <?php echo displayFlashMessage(); ?>
            
            <!-- Informations du compte -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informations du Compte
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong><i class="bi bi-envelope"></i> Email:</strong>
                            <p><?php echo htmlspecialchars($vendor['email']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong><i class="bi bi-shield-check"></i> Statut:</strong>
                            <p><?php echo getStatusBadge($vendor['status']); ?></p>
                        </div>
                        <div class="col-md-12">
                            <strong><i class="bi bi-calendar"></i> Membre depuis:</strong>
                            <p><?php echo formatDate($vendor['created_at']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire de modification -->
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Modifier mes Informations
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="business_name" class="form-label">
                                <i class="bi bi-building"></i> Nom de l'Entreprise *
                            </label>
                            <input type="text" class="form-control" id="business_name" name="business_name" required
                                   value="<?php echo htmlspecialchars($vendor['business_name']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="bi bi-file-text"></i> Description de votre Activité
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($vendor['description']); ?></textarea>
                            <small class="form-text text-muted">
                                Présentez vos produits et votre exploitation aux clients
                            </small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="bi bi-telephone"></i> Téléphone *
                                </label>
                                <input type="tel" class="form-control" id="phone" name="phone" required
                                       value="<?php echo htmlspecialchars($vendor['phone']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">
                                    <i class="bi bi-geo-alt"></i> Adresse *
                                </label>
                                <input type="text" class="form-control" id="address" name="address" required
                                       value="<?php echo htmlspecialchars($vendor['address']); ?>">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Enregistrer les Modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Liens utiles -->
            <div class="card shadow mt-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-link-45deg"></i> Liens Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="dashboard.php" class="btn btn-outline-primary">
                            <i class="bi bi-speedometer2"></i> Tableau de Bord
                        </a>
                        <a href="products.php" class="btn btn-outline-success">
                            <i class="bi bi-box"></i> Mes Produits
                        </a>
                        <a href="orders.php" class="btn btn-outline-info">
                            <i class="bi bi-list-check"></i> Mes Ventes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




