<?php
/**
 * Gestion des Paniers - Administrateur
 * Permet à l'admin de voir tous les paniers actifs
 */
require_once __DIR__ . '/../config/config.php';

requireLogin('admin');

// Initialisation des variables
$carts_by_user = [];
$total_carts = 0;
$total_items = 0;
$total_value = 0;

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion à la base de données");
    }
    
    // Vérifier si la table cart existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'cart'");
    if (!$stmt->fetch()) {
        // Table n'existe pas, pas d'erreur
        $cart_items = [];
    } else {
        // Récupérer tous les paniers avec les informations des utilisateurs et invités
        $query = "
            SELECT 
                c.id as cart_id,
                c.user_id,
                c.session_id,
                COALESCE(u.email, CONCAT('Invité (', LEFT(c.session_id, 8), ')')) as email,
                p.name as product_name,
                p.price as product_price,
                c.quantity,
                (p.price * c.quantity) as total,
                c.created_at,
                v.business_name as vendor_name,
                p.image,
                CASE WHEN c.user_id IS NULL THEN 'guest' ELSE 'user' END as user_type
            FROM cart c
            LEFT JOIN users u ON c.user_id = u.id
            INNER JOIN products p ON c.product_id = p.id
            INNER JOIN vendors v ON p.vendor_id = v.id
            ORDER BY c.created_at DESC
        ";
        
        $stmt = $pdo->query($query);
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Grouper par utilisateur ou session
    $carts_by_user = [];
    foreach ($cart_items as $item) {
        // Utiliser user_id si disponible, sinon session_id
        $key = $item['user_id'] ? 'user_' . $item['user_id'] : 'session_' . $item['session_id'];
        
        if (!isset($carts_by_user[$key])) {
            $carts_by_user[$key] = [
                'email' => $item['email'],
                'user_id' => $item['user_id'],
                'session_id' => $item['session_id'],
                'user_type' => $item['user_type'],
                'items' => [],
                'total' => 0
            ];
        }
        $carts_by_user[$key]['items'][] = $item;
        $carts_by_user[$key]['total'] += $item['total'];
    }
    
    // Statistiques
    $total_carts = count($carts_by_user);
    $total_items = count($cart_items);
    $total_value = array_sum(array_column($carts_by_user, 'total'));
    
} catch (Exception $e) {
    error_log("Erreur admin view_carts: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    // Ne pas afficher d'erreur s'il n'y a simplement pas de paniers
    // $_SESSION['error'] = "Erreur lors du chargement des paniers: " . $e->getMessage();
    $carts_by_user = [];
    $total_carts = 0;
    $total_items = 0;
    $total_value = 0;
}

$page_title = "Gestion des Paniers";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<div class="admin-content">
<div class="container-fluid mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-5">
                <i class="bi bi-cart3"></i> Gestion des Paniers
            </h1>
            <p class="text-muted">Visualisez tous les paniers actifs des clients</p>
        </div>
        <div class="col-auto">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour au Dashboard
            </a>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-left: 4px solid #0d6efd;">
                <div class="card-body">
                    <h3 class="mb-0 text-dark"><?php echo $total_carts; ?></h3>
                    <p class="mb-0 text-dark">Paniers Actifs</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-left: 4px solid #0dcaf0;">
                <div class="card-body">
                    <h3 class="mb-0 text-dark"><?php echo $total_items; ?></h3>
                    <p class="mb-0 text-dark">Articles au Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-left: 4px solid #198754;">
                <div class="card-body">
                    <h3 class="mb-0 text-dark"><?php echo number_format($total_value, 0, ',', ' '); ?> FCFA</h3>
                    <p class="mb-0 text-dark">Valeur Totale</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Liste des paniers -->
    <?php if (empty($carts_by_user)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Aucun panier actif pour le moment.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($carts_by_user as $user_id => $cart): ?>
                <div class="col-12 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h5 class="mb-0">
                                        <i class="bi bi-person-circle"></i> 
                                        <?php echo htmlspecialchars($cart['email']); ?>
                                        <?php if ($cart['user_type'] === 'guest'): ?>
                                            <span class="badge bg-warning text-dark">Invité</span>
                                        <?php else: ?>
                                            <span class="badge bg-info">Utilisateur</span>
                                        <?php endif; ?>
                                    </h5>
                                    <small class="text-muted">
                                        <?php if ($cart['user_id']): ?>
                                            ID Utilisateur: <?php echo $cart['user_id']; ?>
                                        <?php else: ?>
                                            Session: <?php echo htmlspecialchars(substr($cart['session_id'], 0, 20)); ?>...
                                        <?php endif; ?>
                                    </small>
                                </div>
                                <div class="col-auto">
                                    <span class="badge bg-success fs-6">
                                        <?php echo count($cart['items']); ?> article(s)
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Produit</th>
                                            <th>Vendeur</th>
                                            <th>Prix Unitaire</th>
                                            <th>Quantité</th>
                                            <th>Total</th>
                                            <th>Date d'ajout</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart['items'] as $item): ?>
                                            <tr>
                                                <td>
                                                    <?php if ($item['image']): ?>
                                                        <img src="<?php echo BASE_URL . 'assets/images/products/' . htmlspecialchars($item['image']); ?>" 
                                                             alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                                    <?php else: ?>
                                                        <div style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                                            <i class="bi bi-image text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">
                                                        <?php echo htmlspecialchars($item['vendor_name']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo number_format($item['product_price'], 0, ',', ' '); ?> FCFA</td>
                                                <td>
                                                    <span class="badge bg-primary"><?php echo $item['quantity']; ?></span>
                                                </td>
                                                <td>
                                                    <strong><?php echo number_format($item['total'], 0, ',', ' '); ?> FCFA</strong>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m/Y H:i', strtotime($item['created_at'])); ?>
                                                    </small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-success">
                                            <td colspan="5" class="text-end"><strong>Total du Panier:</strong></td>
                                            <td colspan="2">
                                                <strong class="fs-5 text-success">
                                                    <?php echo number_format($cart['total'], 0, ',', ' '); ?> FCFA
                                                </strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
