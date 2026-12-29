<?php
/**
 * Gestion des commandes - Admin
 */
require_once __DIR__ . '/../config/config.php';

requireLogin('admin');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    
    $orderModel = new Order($pdo);
    
    // Récupérer toutes les commandes
    $orders = $orderModel->getAll(100, 0);
    
} catch (Exception $e) {
    error_log("Erreur admin manage_orders: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
    $orders = [];
}

$page_title = "Gestion des Commandes";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<div class="admin-content">
<div class="container-fluid mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-6">
                <i class="bi bi-list-check"></i> Gestion des Commandes
            </h1>
            <p class="text-muted">Vue d'ensemble de toutes les commandes</p>
        </div>
        <div class="col-auto">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour au Dashboard
            </a>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-bag"></i> Toutes les Commandes (<?php echo count($orders); ?>)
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
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                            <i class="bi bi-eye"></i> Détails
                                        </button>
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

<script>
function viewOrderDetails(orderId) {
    alert('Fonctionnalité en développement : Afficher les détails de la commande #' + orderId);
}
</script>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




