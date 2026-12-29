<?php
/**
 * Approbation des vendeurs - Admin
 */
require_once __DIR__ . '/../config/config.php';

requireLogin('admin');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    
    $vendorModel = new Vendor($pdo);
    
    // Traitement de l'approbation/rejet
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $vendor_id = $_POST['vendor_id'] ?? '';
        $action = $_POST['action'] ?? '';
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (verifyCSRFToken($csrf_token) && $vendor_id && in_array($action, ['approve', 'reject'])) {
            $status = ($action === 'approve') ? 'approved' : 'rejected';
            
            if ($vendorModel->updateStatus($vendor_id, $status)) {
                $message = ($action === 'approve') ? "Vendeur approuvé avec succès !" : "Vendeur rejeté.";
                $_SESSION['success'] = $message;
            } else {
                $_SESSION['error'] = "Erreur lors de la mise à jour du statut.";
            }
        }
        redirect(BASE_URL . 'admin/approve_vendors.php');
    }
    
    // Récupérer les vendeurs
    $pending_vendors = $vendorModel->getAll('pending');
    $approved_vendors = $vendorModel->getAll('approved');
    $rejected_vendors = $vendorModel->getAll('rejected');
    
    // Détails d'un vendeur
    $vendor_detail = null;
    if (isset($_GET['id'])) {
        $vendor_detail = $vendorModel->getById($_GET['id']);
    }
    
} catch (Exception $e) {
    error_log("Erreur admin approve_vendors: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
    redirect(BASE_URL . 'admin/index.php');
}

$page_title = "Gestion des Vendeurs";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<div class="admin-content">
<div class="container-fluid mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-6">
                <i class="bi bi-shop"></i> Gestion des Vendeurs
            </h1>
            <p class="text-muted">Approuvez ou rejetez les demandes des vendeurs</p>
        </div>
        <div class="col-auto">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour au Dashboard
            </a>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <?php if ($vendor_detail): ?>
        <!-- Détails du vendeur -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-person-badge"></i> Détails du Vendeur
                    </h5>
                    <a href="approve_vendors.php" class="btn btn-sm btn-light">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-building"></i> Nom de l'Entreprise</h6>
                        <p><?php echo htmlspecialchars($vendor_detail['business_name']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-envelope"></i> Email</h6>
                        <p><?php echo htmlspecialchars($vendor_detail['email']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-telephone"></i> Téléphone</h6>
                        <p><?php echo htmlspecialchars($vendor_detail['phone']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-geo-alt"></i> Adresse</h6>
                        <p><?php echo htmlspecialchars($vendor_detail['address']); ?></p>
                    </div>
                    <div class="col-md-12 mb-3">
                        <h6><i class="bi bi-file-text"></i> Description</h6>
                        <p><?php echo htmlspecialchars($vendor_detail['description']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-calendar"></i> Date d'inscription</h6>
                        <p><?php echo formatDate($vendor_detail['created_at']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-info-circle"></i> Statut Actuel</h6>
                        <p><?php echo getStatusBadge($vendor_detail['status']); ?></p>
                    </div>
                </div>
                
                <?php if ($vendor_detail['status'] === 'pending'): ?>
                    <hr>
                    <div class="d-flex gap-2 justify-content-center">
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <input type="hidden" name="vendor_id" value="<?php echo $vendor_detail['id']; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Approuver ce Vendeur
                            </button>
                        </form>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <input type="hidden" name="vendor_id" value="<?php echo $vendor_detail['id']; ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="btn btn-danger btn-lg" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir rejeter ce vendeur ?')">
                                <i class="bi bi-x-circle"></i> Rejeter
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Vendeurs en attente -->
    <div class="card shadow mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-clock-history"></i> Vendeurs en Attente (<?php echo count($pending_vendors); ?>)
            </h5>
        </div>
        <div class="card-body">
            <?php if (!empty($pending_vendors)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Entreprise</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Date d'inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_vendors as $vendor): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($vendor['business_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                                    <td><?php echo htmlspecialchars($vendor['phone']); ?></td>
                                    <td><?php echo formatDate($vendor['created_at']); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="approve_vendors.php?id=<?php echo $vendor['id']; ?>" class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i> Voir
                                            </a>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <input type="hidden" name="vendor_id" value="<?php echo $vendor['id']; ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-outline-success">
                                                    <i class="bi bi-check"></i> Approuver
                                                </button>
                                            </form>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <input type="hidden" name="vendor_id" value="<?php echo $vendor['id']; ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-outline-danger"
                                                        onclick="return confirm('Rejeter ce vendeur ?')">
                                                    <i class="bi bi-x"></i> Rejeter
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-success mb-0">
                    <i class="bi bi-check-circle"></i> Aucun vendeur en attente d'approbation.
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Vendeurs approuvés -->
    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-check-circle"></i> Vendeurs Approuvés (<?php echo count($approved_vendors); ?>)
            </h5>
        </div>
        <div class="card-body">
            <?php if (!empty($approved_vendors)): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Entreprise</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Date d'approbation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approved_vendors as $vendor): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($vendor['business_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                                    <td><?php echo htmlspecialchars($vendor['phone']); ?></td>
                                    <td><?php echo formatDate($vendor['updated_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Aucun vendeur approuvé pour le moment.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




