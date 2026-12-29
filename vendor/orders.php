<?php
/**
 * Gestion des commandes - Vendeur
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
    $orderModel = new Order($pdo);
    
    $vendor = $vendorModel->getByUserId($_SESSION['user_id']);
    
    if (!$vendor || $vendor['status'] !== 'approved') {
        redirect(BASE_URL . 'vendor/dashboard.php');
    }
    
    // Mise à jour du statut d'une commande
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
        $order_id = cleanInput($_POST['order_id'] ?? '');
        $new_status = cleanInput($_POST['status'] ?? '');
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (verifyCSRFToken($csrf_token) && $order_id && $new_status) {
            if ($orderModel->updateStatus($order_id, $new_status)) {
                $_SESSION['success'] = "Statut de la commande mis à jour avec succès !";
            } else {
                $_SESSION['error'] = "Erreur lors de la mise à jour du statut.";
            }
        }
        redirect(BASE_URL . 'vendor/orders.php');
    }
    
    // Récupérer les commandes du vendeur
    $orders = $orderModel->getByVendor($vendor['id']);
    
    // Détails d'une commande spécifique
    $order_detail = null;
    if (isset($_GET['id'])) {
        $order_detail = $orderModel->getById($_GET['id']);
        if ($order_detail) {
            // Vérifier que la commande contient des produits de ce vendeur
            $has_vendor_items = false;
            foreach ($order_detail['items'] as $item) {
                if ($item['vendor_id'] == $vendor['id']) {
                    $has_vendor_items = true;
                    break;
                }
            }
            if (!$has_vendor_items) {
                $order_detail = null;
            }
        }
    }
    
} catch (Exception $e) {
    error_log("Erreur vendor orders: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
    redirect(BASE_URL . 'vendor/dashboard.php');
}

$page_title = "Mes Ventes";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-6">
                <i class="bi bi-list-check"></i> Mes Ventes
            </h1>
            <p class="text-muted">Gérez vos commandes clients</p>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <?php if ($order_detail): ?>
        <!-- Détails d'une commande -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt"></i> Détails de la Commande #<?php echo $order_detail['id']; ?>
                    </h5>
                    <a href="orders.php" class="btn btn-sm btn-light">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-person"></i> Client</h6>
                        <p><?php echo htmlspecialchars($order_detail['customer_email']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-calendar"></i> Date</h6>
                        <p><?php echo formatDate($order_detail['created_at']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-currency-euro"></i> Montant Total</h6>
                        <p class="fs-4 text-success fw-bold"><?php echo formatPrice($order_detail['total_amount']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="bi bi-info-circle"></i> Statut</h6>
                        <p><?php echo getStatusBadge($order_detail['status']); ?></p>
                    </div>
                </div>
                
                <hr>
                
                <h6 class="mb-3"><i class="bi bi-box"></i> Produits Commandés (Vos Produits)</h6>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix Unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $vendor_total = 0;
                            foreach ($order_detail['items'] as $item): 
                                if ($item['vendor_id'] == $vendor['id']):
                                    $item_total = $item['price'] * $item['quantity'];
                                    $vendor_total += $item_total;
                            ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($item['image']): ?>
                                                <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                                     alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" class="me-2">
                                            <?php endif; ?>
                                            <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo formatPrice($item['price']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><strong><?php echo formatPrice($item_total); ?></strong></td>
                                </tr>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                            <tr class="table-success">
                                <td colspan="3" class="text-end"><strong>Votre Total:</strong></td>
                                <td><strong><?php echo formatPrice($vendor_total); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <hr>
                
                <!-- Mise à jour du statut -->
                <form method="POST" class="mt-3">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="order_id" value="<?php echo $order_detail['id']; ?>">
                    <div class="row align-items-end">
                        <div class="col-md-6">
                            <label for="status" class="form-label">
                                <i class="bi bi-arrow-repeat"></i> Mettre à jour le statut
                            </label>
                            <select class="form-select" id="status" name="status">
                                <option value="pending" <?php echo $order_detail['status'] === 'pending' ? 'selected' : ''; ?>>En attente</option>
                                <option value="confirmed" <?php echo $order_detail['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmée</option>
                                <option value="shipped" <?php echo $order_detail['status'] === 'shipped' ? 'selected' : ''; ?>>Expédiée</option>
                                <option value="delivered" <?php echo $order_detail['status'] === 'delivered' ? 'selected' : ''; ?>>Livrée</option>
                                <option value="cancelled" <?php echo $order_detail['status'] === 'cancelled' ? 'selected' : ''; ?>>Annulée</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" name="update_status" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Liste des commandes -->
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-bag"></i> Toutes mes Ventes
            </h5>
        </div>
        <div class="card-body">
            <?php if (!empty($orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                    <td><?php echo formatDate($order['created_at']); ?></td>
                                    <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                    <td><?php echo getStatusBadge($order['status']); ?></td>
                                    <td>
                                        <a href="orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Aucune commande pour le moment.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




