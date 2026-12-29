<?php
/**
 * Commandes Client
 */
require_once __DIR__ . '/../config/config.php';

requireLogin();

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    
    $orderModel = new Order($pdo);
    
    // Récupérer les commandes du client
    $orders = $orderModel->getByCustomer($_SESSION['user_id']);
    
    // Détails d'une commande spécifique
    $order_detail = null;
    if (isset($_GET['id'])) {
        $order_detail = $orderModel->getById($_GET['id']);
        // Vérifier que c'est bien sa commande
        if ($order_detail && $order_detail['customer_id'] != $_SESSION['user_id']) {
            $order_detail = null;
        }
    }
    
    // Message de succès après commande
    $success_order_id = $_GET['success'] ?? null;
    
} catch (Exception $e) {
    error_log("Erreur customer orders: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
    $orders = [];
}

$page_title = "Mes Commandes";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-5">
                <i class="bi bi-bag"></i> Mes Commandes
            </h1>
            <p class="text-muted">Suivez vos commandes et leur statut</p>
        </div>
    </div>
    
    <?php if ($success_order_id): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle fs-4"></i>
            <h4 class="alert-heading mt-2">Commande validée avec succès !</h4>
            <p>Votre commande <strong>#<?php echo $success_order_id; ?></strong> a été enregistrée.</p>
            <hr>
            <p class="mb-0">Vous recevrez un email de confirmation sous peu.</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php echo displayFlashMessage(); ?>
    
    <?php if ($order_detail): ?>
        <!-- Détails d'une commande -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt"></i> Commande #<?php echo $order_detail['id']; ?>
                    </h5>
                    <a href="orders.php" class="btn btn-sm btn-light">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <h6><i class="bi bi-calendar"></i> Date</h6>
                        <p><?php echo formatDate($order_detail['created_at']); ?></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h6><i class="bi bi-info-circle"></i> Statut</h6>
                        <p><?php echo getStatusBadge($order_detail['status']); ?></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h6><i class="bi bi-currency-euro"></i> Total</h6>
                        <p class="fs-4 text-success fw-bold"><?php echo formatPrice($order_detail['total_amount']); ?></p>
                    </div>
                </div>
                
                <hr>
                
                <h6 class="mb-3"><i class="bi bi-box"></i> Produits Commandés</h6>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Vendeur</th>
                                <th>Prix Unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_detail['items'] as $item): ?>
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
                                    <td>
                                        <i class="bi bi-shop"></i> <?php echo htmlspecialchars($item['vendor_name']); ?>
                                    </td>
                                    <td><?php echo formatPrice($item['price']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><strong><?php echo formatPrice($item['price'] * $item['quantity']); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-success">
                                <td colspan="4" class="text-end"><strong>Total de la commande:</strong></td>
                                <td><strong><?php echo formatPrice($order_detail['total_amount']); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Timeline de statut -->
                <hr>
                <h6 class="mb-3"><i class="bi bi-clock-history"></i> Suivi de Commande</h6>
                <div class="order-timeline">
                    <div class="timeline-item <?php echo in_array($order_detail['status'], ['pending', 'confirmed', 'shipped', 'delivered']) ? 'active' : ''; ?>">
                        <div class="timeline-icon bg-warning"></div>
                        <strong>En attente</strong>
                        <p class="text-muted small">Commande reçue</p>
                    </div>
                    <div class="timeline-item <?php echo in_array($order_detail['status'], ['confirmed', 'shipped', 'delivered']) ? 'active' : ''; ?>">
                        <div class="timeline-icon bg-info"></div>
                        <strong>Confirmée</strong>
                        <p class="text-muted small">Le vendeur a confirmé</p>
                    </div>
                    <div class="timeline-item <?php echo in_array($order_detail['status'], ['shipped', 'delivered']) ? 'active' : ''; ?>">
                        <div class="timeline-icon bg-primary"></div>
                        <strong>Expédiée</strong>
                        <p class="text-muted small">Commande en route</p>
                    </div>
                    <div class="timeline-item <?php echo $order_detail['status'] === 'delivered' ? 'active' : ''; ?>">
                        <div class="timeline-icon bg-success"></div>
                        <strong>Livrée</strong>
                        <p class="text-muted small">Commande reçue</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Liste des commandes -->
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-list-ul"></i> Historique de mes Commandes
            </h5>
        </div>
        <div class="card-body">
            <?php if (!empty($orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Date</th>
                                <th>Articles</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td><?php echo formatDate($order['created_at']); ?></td>
                                    <td>
                                        <?php
                                        $items = $orderModel->getOrderItems($order['id']);
                                        echo count($items) . ' article(s)';
                                        ?>
                                    </td>
                                    <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                    <td><?php echo getStatusBadge($order['status']); ?></td>
                                    <td>
                                        <a href="orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Détails
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0 text-center">
                    <i class="bi bi-info-circle fs-1"></i>
                    <h4 class="mt-3">Aucune commande</h4>
                    <p>Vous n'avez pas encore passé de commande.</p>
                    <a href="products.php" class="btn btn-success">
                        <i class="bi bi-grid"></i> Découvrir les produits
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




