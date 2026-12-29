<?php
/**
 * Dashboard Vendeur
 */
require_once __DIR__ . '/../config/config.php';

// Protéger la page (vendeur uniquement)
requireLogin('vendor');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if ($pdo) {
        $vendorModel = new Vendor($pdo);
        $productModel = new Product($pdo);
        $orderModel = new Order($pdo);
        
        // Récupérer les informations du vendeur
        $vendor = $vendorModel->getByUserId($_SESSION['user_id']);
        
        if (!$vendor) {
            $_SESSION['error'] = "Profil vendeur introuvable.";
            redirect(BASE_URL . 'index.php');
        }
        
        // Vérifier si le compte est approuvé
        if ($vendor['status'] !== 'approved') {
            $page_title = "Compte en attente";
            include __DIR__ . '/../includes/header.php';
            ?>
            <div class="container mt-5">
                <div class="alert alert-warning text-center">
                    <i class="bi bi-hourglass-split" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">Votre compte est en attente d'approbation</h3>
                    <p>Un administrateur examinera votre demande prochainement. Vous recevrez un email une fois votre compte approuvé.</p>
                    <hr>
                    <p class="mb-0">
                        <strong>Statut:</strong> <?php echo getStatusBadge($vendor['status']); ?>
                    </p>
                </div>
                <div class="text-center">
                    <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-primary">
                        <i class="bi bi-house"></i> Retour à l'accueil
                    </a>
                </div>
            </div>
            <?php
            include __DIR__ . '/../includes/footer.php';
            exit;
        }
        
        // Statistiques
        $total_products = count($productModel->getByVendor($vendor['id']));
        $total_sales = $orderModel->getTotalSales($vendor['id']);
        $recent_orders = $orderModel->getByVendor($vendor['id']);
        $pending_orders = array_filter($recent_orders, function($order) {
            return $order['status'] === 'pending';
        });
        
    } else {
        $_SESSION['error'] = "Erreur de connexion à la base de données.";
        redirect(BASE_URL . 'index.php');
    }
} catch (Exception $e) {
    error_log("Erreur vendor dashboard: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
    redirect(BASE_URL . 'index.php');
}

$page_title = "Tableau de Bord Vendeur";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-5">
                <i class="bi bi-speedometer2"></i> Tableau de Bord Vendeur
            </h1>
            <p class="lead text-muted">
                Bienvenue, <strong><?php echo htmlspecialchars($vendor['business_name']); ?></strong>
            </p>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card success">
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
        
        <div class="col-md-4">
            <div class="stat-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo count($pending_orders); ?></div>
                        <div class="stat-label">Commandes en attente</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo formatPrice($total_sales); ?></div>
                        <div class="stat-label">Ventes totales</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-currency-euro"></i>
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
                        <a href="products.php?action=add" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Ajouter un Produit
                        </a>
                        <a href="products.php" class="btn btn-primary">
                            <i class="bi bi-box"></i> Gérer mes Produits
                        </a>
                        <a href="orders.php" class="btn btn-info text-white">
                            <i class="bi bi-list-check"></i> Voir mes Ventes
                        </a>
                        <a href="profile.php" class="btn btn-secondary">
                            <i class="bi bi-person"></i> Modifier mon Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Commandes Récentes -->
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-bag"></i> Dernières Commandes
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_orders)): ?>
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
                                    <?php 
                                    $displayed = 0;
                                    foreach ($recent_orders as $order): 
                                        if ($displayed >= 10) break;
                                        $displayed++;
                                    ?>
                                        <tr>
                                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                            <td><?php echo formatDate($order['created_at']); ?></td>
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
                        <div class="text-center mt-3">
                            <a href="orders.php" class="btn btn-primary">
                                <i class="bi bi-list-check"></i> Voir toutes les commandes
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

<?php include __DIR__ . '/../includes/footer.php'; ?>




