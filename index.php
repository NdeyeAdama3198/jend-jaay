<?php
/**
 * Page d'accueil du site
 */
require_once __DIR__ . '/config/config.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if ($pdo) {
        $productModel = new Product($pdo);
        
        // Récupérer les derniers produits (4 sur page d'accueil)
        $latest_products = $productModel->getAll(4, 0);
        
        // Récupérer les catégories
        $categories = $productModel->getCategories();
    } else {
        $latest_products = [];
        $categories = [];
    }
} catch (Exception $e) {
    error_log("Erreur index: " . $e->getMessage());
    $latest_products = [];
    $categories = [];
}

$page_title = "Accueil";
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold text-white">🇸🇳 Bienvenue sur Jënd-Jaay</h1>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="customer/products.php" class="btn btn-light btn-holographic btn-lg px-4">
                                <i class="bi bi-basket"></i> Découvrir les Produits
                            </a>
                            <?php if (!isLoggedIn()): ?>
                                <a href="auth/vendor_register.php" class="btn btn-outline-light btn-holographic btn-lg px-4">
                                    <i class="bi bi-shop"></i> Devenir Vendeur
                                </a>
                            <?php endif; ?>
                        </div>
    </div>
</section>

<div class="container my-5">
    <!-- Messages flash -->
    <?php echo displayFlashMessage(); ?>
    
    <!-- Avantages -->
    <section class="mb-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-truck text-success" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Livraison partout au Sénégal</h4>
                        <p class="text-muted">
                            Produits frais livrés dans toutes les régions du Sénégal 🇸🇳
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-award text-success" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Qualité Teranga</h4>
                        <p class="text-muted">
                            Tous nos vendeurs sont vérifiés. Produits 100% sénégalais 🇸🇳
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-heart text-success" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Ekonomi Lokaal</h4>
                        <p class="text-muted">
                            Soutenons nos producteurs et l'économie sénégalaise
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Section Statistiques -->
    <section class="statistics-section mb-5">
        <div class="statistics-container">
            <div class="stat-item">
                <h2 class="stat-number">23 +</h2>
                <p class="stat-label">Agriculteurs partenaires</p>
            </div>
            <div class="stat-item">
                <h2 class="stat-number">50</h2>
                <p class="stat-label">Produits disponibles</p>
            </div>
            <div class="stat-item">
                <h2 class="stat-number">11</h2>
                <p class="stat-label">Clients satisfaits</p>
            </div>
            <div class="stat-item">
                <h2 class="stat-number">8h/18h</h2>
                <p class="stat-label">Livraison garantie</p>
            </div>
        </div>
    </section>
    
    <!-- Section Mission -->
    <section class="mission-section mb-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="mission-card text-center">
                    <div class="mission-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h4 class="mission-card-title">Soutenir Les Agriculteurs</h4>
                    <p class="mission-card-text">
                        Nous offrons une plateforme pour mettre en valeur le travail des producteurs locaux 
                        et leur garantir des débouchés fiables.
                    </p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="mission-card text-center">
                    <div class="mission-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4 class="mission-card-title">Stockage Sécurisé</h4>
                    <p class="mission-card-text">
                        Notre centre de stockage moderne préserve la qualité et la fraîcheur des produits 
                        avant leur distribution
                    </p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="mission-card text-center">
                    <div class="mission-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h4 class="mission-card-title">Livraison Rapide</h4>
                    <p class="mission-card-text">
                        Distribution efficace aux revendeurs, marchés et particuliers avec un service 
                        de livraison à domicile.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Catégories -->
    <?php if (!empty($categories)): ?>
    <section class="mb-5">
        <h2 class="text-center mb-4">
            <i class="bi bi-grid"></i> Nos Catégories
        </h2>
        <div class="category-filter justify-content-center">
            <?php foreach ($categories as $category): ?>
                <a href="customer/products.php?category=<?php echo urlencode($category); ?>" 
                   class="btn btn-outline-success">
                    <?php echo htmlspecialchars($category); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Derniers Produits -->
    <section>
        <h2 class="text-center mb-4">
            <i class="bi bi-star"></i> Derniers Produits Ajoutés
        </h2>
        
        <?php if (!empty($latest_products)): ?>
            <div class="row">
                <?php foreach ($latest_products as $product): ?>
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
                                <span class="badge bg-success product-category-badge">
                                    <?php echo htmlspecialchars($product['category']); ?>
                                </span>
                                <h5 class="card-title product-name"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <div class="product-info">
                                    <div class="product-price-line">
                                        <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                    </div>
                                    <div class="product-stock-line">
                                        <span class="product-stock">
                                            <i class="bi bi-box-seam"></i> <?php echo $product['stock']; ?> en stock
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-3 d-grid">
                                    <?php if ($product['stock'] > 0): ?>
                                        <button class="btn btn-success" 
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
            
            <div class="text-center mt-4">
                <a href="customer/products.php" class="btn btn-success btn-lg">
                    <i class="bi bi-grid"></i> Voir tous les produits
                </a>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucun produit disponible pour le moment.
            </div>
        <?php endif; ?>
    </section>
    
    <!-- Call to Action Vendeur -->
    <?php if (!isLoggedIn() || (isLoggedIn() && !hasRole('vendor'))): ?>
    <section class="my-5 py-5 rounded" style="background: linear-gradient(135deg, #00853E 0%, #00A651 100%) !important; color: white !important;">
        <div class="container text-center">
            <div class="row align-items-center">
                <div class="col-md-8 mx-auto">
                    <div style="font-size: 4rem; margin-bottom: 20px;">🏪</div>
                    <h2 class="mb-3" style="font-weight: 900; font-size: 2.5rem; color: white;">Vous êtes Client ou Vendeur ?</h2>
                    <p class="lead mb-4" style="font-size: 1.3rem;">
                        Créez votre compte vendeur GRATUITEMENT et publiez vos propres produits sur Jënd-Jaay ! 🇸🇳
                    </p>
                    
                    <div class="row text-start mb-4">
                        <div class="col-md-6 mb-3">
                            <div style="background: rgba(255,255,255,0.2); padding: 20px; border-radius: 15px; border: 2px solid rgba(255,255,255,0.3);">
                                <h5 style="color: white; font-weight: bold;">✅ Inscription Gratuite</h5>
                                <p style="margin: 0; color: white;">Créez votre profil vendeur en 2 minutes</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div style="background: rgba(255,255,255,0.2); padding: 20px; border-radius: 15px; border: 2px solid rgba(255,255,255,0.3);">
                                <h5 style="color: white; font-weight: bold;">✅ Publiez Vos Produits</h5>
                                <p style="margin: 0; color: white;">Ajoutez photos, prix et descriptions</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div style="background: rgba(255,255,255,0.2); padding: 20px; border-radius: 15px; border: 2px solid rgba(255,255,255,0.3);">
                                <h5 style="color: white; font-weight: bold;">✅ Gérez Vos Ventes</h5>
                                <p style="margin: 0; color: white;">Suivez vos commandes en temps réel</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div style="background: rgba(255,255,255,0.2); padding: 20px; border-radius: 15px; border: 2px solid rgba(255,255,255,0.3);">
                                <h5 style="color: white; font-weight: bold;">✅ Touchez Plus de Clients</h5>
                                <p style="margin: 0; color: white;">Vendez partout au Sénégal</p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="auth/vendor_register.php" class="btn btn-light" style="font-size: 1.1rem; font-weight: 600; border-radius: 50px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); padding: 12px 30px; display: inline-flex; align-items: center; gap: 10px;">
                        <i class="bi bi-person-plus-fill" style="font-size: 1.3rem;"></i> S'inscrire
                    </a>
                    
                    <p style="margin-top: 20px; opacity: 0.8;">
                        <i class="bi bi-clock"></i> Approbation en 24h maximum
                    </p>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>




