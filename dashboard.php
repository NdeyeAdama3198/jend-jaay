<?php
/**
 * Tableau de Bord Général - Jënd-Jaay
 * Statistiques et aperçu du site
 */
require_once __DIR__ . '/config/config.php';

$page_title = "Tableau de Bord";

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if ($pdo) {
        // Statistiques générales
        
        // Nombre total de produits
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
        $total_products = $stmt->fetch()['total'];
        
        // Nombre de produits en stock
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM products WHERE stock > 0");
        $products_in_stock = $stmt->fetch()['total'];
        
        // Nombre de vendeurs
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'vendor'");
        $total_vendors = $stmt->fetch()['total'];
        
        // Nombre de vendeurs approuvés
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM vendors WHERE status = 'approved'");
        $approved_vendors = $stmt->fetch()['total'];
        
        // Nombre de clients
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
        $total_customers = $stmt->fetch()['total'];
        
        // Nombre de commandes
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
        $total_orders = $stmt->fetch()['total'];
        
        // Commandes en attente
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
        $pending_orders = $stmt->fetch()['total'];
        
        // Commandes livrées
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE status = 'delivered'");
        $delivered_orders = $stmt->fetch()['total'];
        
        // Revenu total (somme de toutes les commandes livrées)
        $stmt = $pdo->query("SELECT SUM(total_amount) as revenue FROM orders WHERE status = 'delivered'");
        $total_revenue = $stmt->fetch()['revenue'] ?? 0;
        
        // Produits les plus vendus (top 5)
        $stmt = $pdo->query("
            SELECT p.name, p.image, SUM(oi.quantity) as total_sold, p.price
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            GROUP BY p.id
            ORDER BY total_sold DESC
            LIMIT 5
        ");
        $top_products = $stmt->fetchAll();
        
        // Catégories avec nombre de produits
        $stmt = $pdo->query("
            SELECT category, COUNT(*) as count
            FROM products
            GROUP BY category
            ORDER BY count DESC
        ");
        $categories_stats = $stmt->fetchAll();
        
        // Dernières commandes
        $stmt = $pdo->query("
            SELECT o.*, u.username as customer_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
            LIMIT 5
        ");
        $recent_orders = $stmt->fetchAll();
        
        // Produits avec stock faible (< 10)
        $stmt = $pdo->query("
            SELECT p.*, v.business_name
            FROM products p
            LEFT JOIN vendors v ON p.vendor_id = v.id
            WHERE p.stock < 10 AND p.stock > 0
            ORDER BY p.stock ASC
            LIMIT 5
        ");
        $low_stock_products = $stmt->fetchAll();
        
    } else {
        throw new Exception("Erreur de connexion à la base de données");
    }
} catch (Exception $e) {
    error_log("Erreur dashboard: " . $e->getMessage());
    $error_message = "Erreur lors du chargement des statistiques";
}

include __DIR__ . '/includes/header.php';
?>

<style>
/* === Dashboard Styles === */
.dashboard-container {
    padding: 40px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}

.dashboard-header {
    background: linear-gradient(135deg, #00853E 0%, #00A651 100%);
    color: white;
    padding: 40px 0;
    margin-bottom: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 133, 62, 0.3);
}

.dashboard-header h1 {
    font-size: 2.5rem;
    font-weight: 900;
    margin: 0;
}

.dashboard-header p {
    font-size: 1.1rem;
    margin: 10px 0 0 0;
    opacity: 0.9;
}

/* Stat Cards */
.stat-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #00853E, #FCD116, #E31B23);
}

.stat-icon {
    font-size: 3rem;
    margin-bottom: 15px;
}

.stat-value {
    font-size: 2.5rem;
    font-weight: 900;
    color: #00853E;
    margin: 10px 0;
}

.stat-label {
    font-size: 1rem;
    color: #666;
    font-weight: 600;
}

.stat-subtext {
    font-size: 0.85rem;
    color: #999;
    margin-top: 5px;
}

/* Charts and Tables */
.dashboard-section {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.dashboard-section h3 {
    color: #00853E;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 3px solid #FCD116;
}

.product-item {
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 15px;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.product-item:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.product-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 10px;
    margin-right: 15px;
}

.product-item-info {
    flex: 1;
}

.product-item-name {
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
}

.product-item-meta {
    font-size: 0.85rem;
    color: #666;
}

.category-bar {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.category-name {
    width: 120px;
    font-weight: 600;
    color: #333;
}

.category-progress {
    flex: 1;
    height: 30px;
    background: #e9ecef;
    border-radius: 15px;
    overflow: hidden;
    margin: 0 15px;
}

.category-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #00853E, #00A651);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.85rem;
    transition: width 0.5s ease;
}

.category-count {
    font-weight: 700;
    color: #00853E;
    min-width: 50px;
    text-align: right;
}

/* Orders Table */
.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    background: #00853E;
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 700;
}

.orders-table td {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
}

.orders-table tr:hover {
    background: #f8f9fa;
}

.status-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.status-pending { background: #FCD116; color: #333; }
.status-confirmed { background: #17a2b8; color: white; }
.status-shipped { background: #007bff; color: white; }
.status-delivered { background: #00853E; color: white; }
.status-cancelled { background: #E31B23; color: white; }

/* Responsive */
@media (max-width: 768px) {
    .dashboard-header h1 {
        font-size: 1.8rem;
    }
    
    .stat-card {
        margin-bottom: 20px;
    }
    
    .orders-table {
        font-size: 0.85rem;
    }
    
    .orders-table th,
    .orders-table td {
        padding: 10px 5px;
    }
}
</style>

<div class="dashboard-container">
    <div class="container">
        
        <!-- Header -->
        <div class="dashboard-header text-center">
            <h1>📊 Tableau de Bord Jënd-Jaay</h1>
            <p>Vue d'ensemble de votre plateforme de produits sénégalais 🇸🇳</p>
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php else: ?>
        
        <!-- Statistiques Principales -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon">📦</div>
                    <div class="stat-value"><?php echo $total_products; ?></div>
                    <div class="stat-label">Produits Total</div>
                    <div class="stat-subtext"><?php echo $products_in_stock; ?> en stock</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon">🏪</div>
                    <div class="stat-value"><?php echo $approved_vendors; ?></div>
                    <div class="stat-label">Vendeurs Actifs</div>
                    <div class="stat-subtext"><?php echo $total_vendors; ?> au total</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon">👥</div>
                    <div class="stat-value"><?php echo $total_customers; ?></div>
                    <div class="stat-label">Clients</div>
                    <div class="stat-subtext">Utilisateurs inscrits</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-value"><?php echo $total_orders; ?></div>
                    <div class="stat-label">Commandes</div>
                    <div class="stat-subtext"><?php echo $pending_orders; ?> en attente</div>
                </div>
            </div>
        </div>
        
        <!-- Revenu et Statuts -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="stat-card text-center">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value"><?php echo formatPrice($total_revenue); ?></div>
                    <div class="stat-label">Revenu Total</div>
                    <div class="stat-subtext"><?php echo $delivered_orders; ?> commandes livrées</div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="stat-card">
                    <h4 class="text-center mb-3" style="color: #00853E;">Statut des Commandes</h4>
                    <div class="row text-center">
                        <div class="col-4">
                            <div style="font-size: 2rem;">⏳</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #FCD116;"><?php echo $pending_orders; ?></div>
                            <div style="font-size: 0.85rem; color: #666;">En attente</div>
                        </div>
                        <div class="col-4">
                            <div style="font-size: 2rem;">🚚</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #17a2b8;">
                                <?php 
                                $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE status = 'shipped'");
                                echo $stmt->fetch()['total'];
                                ?>
                            </div>
                            <div style="font-size: 0.85rem; color: #666;">En livraison</div>
                        </div>
                        <div class="col-4">
                            <div style="font-size: 2rem;">✅</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #00853E;"><?php echo $delivered_orders; ?></div>
                            <div style="font-size: 0.85rem; color: #666;">Livrées</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Produits les Plus Vendus -->
        <div class="dashboard-section">
            <h3>🏆 Top 5 Produits les Plus Vendus</h3>
            <?php if (!empty($top_products)): ?>
                <?php foreach ($top_products as $product): ?>
                    <div class="product-item">
                        <?php if ($product['image']): ?>
                            <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo $product['image']; ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <div style="width: 60px; height: 60px; background: #e9ecef; border-radius: 10px; margin-right: 15px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-image" style="font-size: 1.5rem; color: #999;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="product-item-info">
                            <div class="product-item-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-item-meta">
                                <span style="color: #00853E; font-weight: 700;"><?php echo $product['total_sold']; ?> vendus</span>
                                <span style="margin: 0 10px;">•</span>
                                <span><?php echo formatPrice($product['price']); ?></span>
                            </div>
                        </div>
                        <div style="font-size: 2rem;">🔥</div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted text-center">Aucune vente enregistrée</p>
            <?php endif; ?>
        </div>
        
        <!-- Catégories -->
        <div class="dashboard-section">
            <h3>📂 Répartition par Catégories</h3>
            <?php if (!empty($categories_stats)): ?>
                <?php
                $max_count = max(array_column($categories_stats, 'count'));
                foreach ($categories_stats as $cat):
                    $percentage = ($cat['count'] / $max_count) * 100;
                ?>
                    <div class="category-bar">
                        <div class="category-name"><?php echo htmlspecialchars($cat['category']); ?></div>
                        <div class="category-progress">
                            <div class="category-progress-bar" style="width: <?php echo $percentage; ?>%;">
                                <?php echo round($percentage, 1); ?>%
                            </div>
                        </div>
                        <div class="category-count"><?php echo $cat['count']; ?> produits</div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted text-center">Aucune catégorie</p>
            <?php endif; ?>
        </div>
        
        <!-- Stock Faible -->
        <?php if (!empty($low_stock_products)): ?>
        <div class="dashboard-section">
            <h3>⚠️ Produits avec Stock Faible</h3>
            <?php foreach ($low_stock_products as $product): ?>
                <div class="product-item">
                    <?php if ($product['image']): ?>
                        <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo $product['image']; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php else: ?>
                        <div style="width: 60px; height: 60px; background: #e9ecef; border-radius: 10px; margin-right: 15px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-image" style="font-size: 1.5rem; color: #999;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="product-item-info">
                        <div class="product-item-name"><?php echo htmlspecialchars($product['name']); ?></div>
                        <div class="product-item-meta">
                            <span style="color: #E31B23; font-weight: 700;">⚠️ Stock: <?php echo $product['stock']; ?></span>
                            <?php if ($product['business_name']): ?>
                                <span style="margin: 0 10px;">•</span>
                                <span><?php echo htmlspecialchars($product['business_name']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Dernières Commandes -->
        <div class="dashboard-section">
            <h3>🛒 Dernières Commandes</h3>
            <?php if (!empty($recent_orders)): ?>
                <div class="table-responsive">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php
                                            $status_labels = [
                                                'pending' => 'En attente',
                                                'confirmed' => 'Confirmée',
                                                'shipped' => 'Expédiée',
                                                'delivered' => 'Livrée',
                                                'cancelled' => 'Annulée'
                                            ];
                                            echo $status_labels[$order['status']] ?? $order['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center">Aucune commande</p>
            <?php endif; ?>
        </div>
        
        <!-- Actions Rapides -->
        <div class="dashboard-section text-center">
            <h3>⚡ Actions Rapides</h3>
            <div class="row mt-4">
                <div class="col-md-3 mb-3">
                    <a href="customer/products.php" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-grid"></i><br>Voir Tous les Produits
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="admin/index.php" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-speedometer2"></i><br>Admin
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="admin/approve_vendors.php" class="btn btn-warning btn-lg w-100">
                        <i class="bi bi-shop"></i><br>Gérer Vendeurs
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="index.php" class="btn btn-info btn-lg w-100">
                        <i class="bi bi-house"></i><br>Accueil
                    </a>
                </div>
            </div>
        </div>
        
        <?php endif; ?>
        
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>


