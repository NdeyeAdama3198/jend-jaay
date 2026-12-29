<?php
/**
 * Catalogue de produits - Client
 */
require_once __DIR__ . '/../config/config.php';

$category = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$items_per_page = 12;
$offset = ($page - 1) * $items_per_page;
$products = [];
$categories = [];
$total_products = 0;

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    
    $productModel = new Product($pdo);
    
    // Récupérer les produits
    $products = $productModel->getAll($items_per_page, $offset, $category, $search);
    $total_products = $productModel->count($category, $search);
    
    // Récupérer les catégories pour les filtres
    $categories = $productModel->getCategories();
    
} catch (Exception $e) {
    error_log("Erreur customer products: " . $e->getMessage());
    $products = [];
    $categories = [];
    $total_products = 0;
}

$page_title = "Catalogue de Produits";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-5">
                <i class="bi bi-grid"></i> Catalogue de Produits
            </h1>
            <p class="text-muted">Découvrez nos produits locaux</p>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <!-- Barre de recherche et filtres -->
    <div class="row mb-4">
        <div class="col-md-8 mb-3">
            <div class="search-bar">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="form-control" id="searchInput" 
                       placeholder="Rechercher un produit..." 
                       value="<?php echo htmlspecialchars($search ?? ''); ?>"
                       onkeyup="if(event.key==='Enter') searchProducts(this.value)">
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <select class="form-select" onchange="if(this.value) filterByCategory(this.value); else window.location.href='products.php'">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" 
                            <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    
    <!-- Filtres par badges -->
    <?php if (!empty($categories)): ?>
    <div class="category-filter mb-4">
        <a href="products.php" class="btn btn-outline-success <?php echo !($category ?? null) ? 'active' : ''; ?>">
            <i class="bi bi-grid"></i> Tous
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="products.php?category=<?php echo urlencode($cat); ?>" 
               class="btn btn-outline-success <?php echo (($category ?? null) === $cat) ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat); ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <!-- Résultats de recherche -->
    <?php if (($search ?? null) || ($category ?? null)): ?>
    <div class="alert alert-info">
        <i class="bi bi-funnel"></i> 
        <?php if (($search ?? null)): ?>
            Résultats pour "<strong><?php echo htmlspecialchars($search ?? ''); ?></strong>"
        <?php endif; ?>
        <?php if (($category ?? null)): ?>
            <?php echo ($search ?? null) ? ' dans la catégorie ' : 'Catégorie: '; ?>
            <strong><?php echo htmlspecialchars($category ?? ''); ?></strong>
        <?php endif; ?>
        - <?php echo $total_products; ?> produit(s) trouvé(s)
        <a href="products.php" class="btn btn-sm btn-outline-info float-end">
            <i class="bi bi-x-circle"></i> Réinitialiser
        </a>
    </div>
    <?php endif; ?>
    
    <!-- Grille de produits -->
    <?php if (!empty($products)): ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-3 mb-4 fade-in">
                    <div class="card product-card parallax-card h-100">
                        <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                            <span class="badge bg-warning">Stock limité</span>
                        <?php elseif ($product['stock'] == 0): ?>
                            <span class="badge bg-danger">Rupture</span>
                        <?php endif; ?>
                        
                        <?php if ($product['image']): ?>
                            <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="cursor: pointer;"
                                 onclick="showProductDetails(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo addslashes($product['image']); ?>', <?php echo $product['vendor_id']; ?>, '<?php echo addslashes($product['category']); ?>', <?php echo $product['stock']; ?>, '<?php echo addslashes($product['description'] ?? ''); ?>', '<?php echo addslashes($product['vendor_name'] ?? ''); ?>')"
                                 onerror="this.src='<?php echo BASE_URL; ?>assets/images/no-image.jpg'">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px; cursor: pointer;"
                                 onclick="showProductDetails(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '', <?php echo $product['vendor_id']; ?>, '<?php echo addslashes($product['category']); ?>', <?php echo $product['stock']; ?>, '<?php echo addslashes($product['description'] ?? ''); ?>', '<?php echo addslashes($product['vendor_name'] ?? ''); ?>')">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <span class="badge bg-success mb-2"><?php echo htmlspecialchars($product['category']); ?></span>
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <div class="product-info mb-3">
                                <div class="product-price-line">
                                    <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                </div>
                                <div class="product-stock-line">
                                    <span class="product-stock <?php echo $product['stock'] == 0 ? 'text-danger' : ''; ?>">
                                        <i class="bi bi-box-seam"></i> <?php echo $product['stock']; ?> en stock
                                    </span>
                                </div>
                            </div>
                            <div class="d-grid">
                                <?php if ($product['stock'] > 0): ?>
                                    <button class="btn btn-success btn-holographic" 
                                            onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo addslashes($product['image']); ?>', <?php echo $product['vendor_id']; ?>)">
                                        <i class="bi bi-cart-plus"></i> Ajouter au panier
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary" disabled>
                                        <i class="bi bi-x-circle"></i> Indisponible
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_products > $items_per_page): ?>
            <div class="mt-4">
                <?php 
                $url = 'products.php';
                if ($category) $url .= '?category=' . urlencode($category) . '&';
                elseif ($search) $url .= '?search=' . urlencode($search) . '&';
                else $url .= '?';
                
                echo paginate($total_products, $items_per_page, $page, $url);
                ?>
            </div>
        <?php endif; ?>
        
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle fs-1"></i>
            <h4 class="mt-3">Aucun produit trouvé</h4>
            <p>Essayez de modifier vos critères de recherche.</p>
            <a href="products.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Voir tous les produits
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




