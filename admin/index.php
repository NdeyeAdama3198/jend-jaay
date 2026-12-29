<?php
/**
 * Dashboard Administrateur
 */
require_once __DIR__ . '/../config/config.php';

requireLogin('admin');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    
    $userModel = new User($pdo);
    $vendorModel = new Vendor($pdo);
    $productModel = new Product($pdo);
    $orderModel = new Order($pdo);
    
    // Statistiques globales
    $total_users = count($userModel->getAll());
    $total_vendors = count($vendorModel->getAll());
    $pending_vendors = count($vendorModel->getAll('pending'));
    $total_products = $productModel->count();
    $total_orders = count($orderModel->getAll(1000, 0));
    $total_sales = $orderModel->getTotalSales();
    
    // Commandes récentes
    $recent_orders = $orderModel->getAll(10, 0);
    
    // Vendeurs en attente
    $vendors_pending = $vendorModel->getAll('pending');
    
} catch (Exception $e) {
    error_log("Erreur admin index: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
}

$page_title = "Dashboard Administrateur";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<div class="admin-content">
<div class="container-fluid mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-5">
                <i class="bi bi-speedometer2"></i> Dashboard Administrateur
            </h1>
            <p class="text-muted">Vue d'ensemble de la plateforme</p>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo $total_users; ?></div>
                        <div class="stat-label">Utilisateurs</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stat-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo $total_vendors; ?></div>
                        <div class="stat-label">Vendeurs</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stat-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo $total_products; ?></div>
                        <div class="stat-label">Produits</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stat-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo formatPrice($total_sales); ?></div>
                        <div class="stat-label">Ventes Totales</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions Rapides -->
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-lightning"></i> Actions Rapides
                    </h5>
                    <div class="d-grid gap-2 d-md-flex">
                        <a href="approve_vendors.php" class="btn btn-warning">
                            <i class="bi bi-clock-history"></i> Vendeurs en attente (<?php echo $pending_vendors; ?>)
                        </a>
                        <a href="manage_orders.php" class="btn btn-info text-white">
                            <i class="bi bi-list-check"></i> Gérer les Commandes
                        </a>
                        <a href="view_carts.php" class="btn btn-success">
                            <i class="bi bi-cart3"></i> Voir les Paniers
                        </a>
                        <a href="manage_users.php" class="btn btn-primary">
                            <i class="bi bi-people"></i> Gérer les Utilisateurs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Vendeurs en attente -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Vendeurs en Attente d'Approbation
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($vendors_pending)): ?>
                        <div class="list-group">
                            <?php foreach (array_slice($vendors_pending, 0, 5) as $vendor): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($vendor['business_name']); ?></h6>
                                            <small class="text-muted">
                                                <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($vendor['email']); ?>
                                            </small>
                                        </div>
                                        <div>
                                            <a href="approve_vendors.php?id=<?php echo $vendor['id']; ?>" class="btn btn-sm btn-success">
                                                Examiner
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($vendors_pending) > 5): ?>
                            <div class="text-center mt-3">
                                <a href="approve_vendors.php" class="btn btn-warning">
                                    Voir tous (<?php echo count($vendors_pending); ?>)
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle"></i> Aucun vendeur en attente d'approbation.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Commandes Récentes -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-bag"></i> Commandes Récentes
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_orders)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Client</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($recent_orders, 0, 5) as $order): ?>
                                        <tr>
                                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                            <td><?php echo formatPrice($order['total_amount']); ?></td>
                                            <td><?php echo getStatusBadge($order['status']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="manage_orders.php" class="btn btn-info text-white">
                                Voir toutes les commandes
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i> Aucune commande pour le moment.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




