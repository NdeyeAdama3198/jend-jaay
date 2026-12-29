<?php
/**
 * PAGE DE DÉMONSTRATION - Design Ultra-Moderne 2026
 * Cette page présente tous les effets visuels du nouveau design
 */
require_once __DIR__ . '/config/config.php';

$page_title = "Démonstration Design Ultra-Moderne 2026";
include __DIR__ . '/includes/header.php';
?>

<style>
    .demo-section {
        padding: 50px 0;
        border-bottom: 2px solid rgba(0, 133, 62, 0.1);
    }
    
    .demo-title {
        text-align: center;
        margin-bottom: 40px;
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #00853E, #FCD116, #E31B23);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .effect-card {
        padding: 30px;
        margin-bottom: 30px;
        border-radius: 20px;
        background: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
</style>

<!-- Hero Section avec Effet -->
<div class="hero-section py-5">
    <div class="container text-center text-white">
        <h1 class="display-3 fw-bold mb-4">Jënd-Jaay Ultra-Moderne 2026 🇸🇳</h1>
        <p class="lead mb-4">Design de Dernière Génération</p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <button class="btn btn-light btn-holographic btn-lg px-5">
                <i class="bi bi-magic"></i> Effet Holographique
            </button>
            <button class="btn btn-outline-light btn-holographic btn-lg px-5">
                <i class="bi bi-stars"></i> Animation Magique
            </button>
        </div>
    </div>
</div>

<div class="container my-5">
    
    <!-- Section 1: Cartes Parallax 3D -->
    <section class="demo-section">
        <h2 class="demo-title">🎴 Cartes Parallax 3D</h2>
        <p class="text-center text-muted mb-5">Passez votre souris sur les cartes pour voir l'effet 3D</p>
        
        <div class="row">
            <?php 
            $demo_products = [
                ['name' => 'Tomates fraîches', 'price' => 1500, 'image' => 'tomates.jpg', 'category' => 'Légumes'],
                ['name' => 'Mangues Kent', 'price' => 2500, 'image' => 'mangues.jpg', 'category' => 'Fruits'],
                ['name' => 'Pain Tapalapa', 'price' => 500, 'image' => 'tapalapa.jpg', 'category' => 'Boulangerie'],
                ['name' => 'Bissap rouge', 'price' => 800, 'image' => 'bissap.jpg', 'category' => 'Boissons'],
            ];
            
            foreach ($demo_products as $product): ?>
                <div class="col-md-6 col-lg-3 mb-4 fade-in">
                    <div class="card product-card parallax-card h-100">
                        <span class="badge bg-success">Nouveau</span>
                        <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo $product['image']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo $product['name']; ?>">
                        <div class="card-body">
                            <span class="badge bg-success mb-2"><?php echo $product['category']; ?></span>
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price fs-4"><?php echo formatPrice($product['price']); ?></span>
                            </div>
                            <button class="btn btn-success btn-holographic w-100">
                                <i class="bi bi-cart-plus"></i> Ajouter
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- Section 2: Boutons Holographiques -->
    <section class="demo-section">
        <h2 class="demo-title">✨ Boutons Holographiques</h2>
        <p class="text-center text-muted mb-5">Cliquez pour voir l'effet ripple</p>
        
        <div class="row justify-content-center">
            <div class="col-auto mb-3">
                <button class="btn btn-success btn-holographic btn-lg px-5">
                    <i class="bi bi-basket"></i> Découvrir
                </button>
            </div>
            <div class="col-auto mb-3">
                <button class="btn btn-warning btn-holographic btn-lg px-5">
                    <i class="bi bi-shop"></i> Devenir Vendeur
                </button>
            </div>
            <div class="col-auto mb-3">
                <button class="btn btn-danger btn-holographic btn-lg px-5">
                    <i class="bi bi-heart-fill"></i> Favoris
                </button>
            </div>
        </div>
    </section>
    
    <!-- Section 3: Effet Glass (Glassmorphism) -->
    <section class="demo-section">
        <h2 class="demo-title">🔮 Glassmorphism</h2>
        <p class="text-center text-muted mb-5">Effet de verre dépoli moderne</p>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="glass-effect p-5 rounded-4 text-center">
                    <h3 class="mb-4">Effet Verre Moderne</h3>
                    <p class="lead">Ce panneau utilise le backdrop-filter pour créer un effet de verre dépoli élégant et moderne.</p>
                    <button class="btn btn-light btn-holographic mt-3">
                        <i class="bi bi-eye"></i> Découvrir
                    </button>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Section 4: Statistiques Animées -->
    <section class="demo-section">
        <h2 class="demo-title">📊 Statistiques Animées</h2>
        <p class="text-center text-muted mb-5">Les chiffres s'animent au scroll</p>
        
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 rounded-4 text-white">
                    <i class="bi bi-people-fill fs-1 mb-3"></i>
                    <h2 class="stat-number" data-target="1250">0</h2>
                    <p class="mb-0">Clients</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 rounded-4 text-white">
                    <i class="bi bi-shop fs-1 mb-3"></i>
                    <h2 class="stat-number" data-target="87">0</h2>
                    <p class="mb-0">Vendeurs</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 rounded-4 text-white">
                    <i class="bi bi-box-seam fs-1 mb-3"></i>
                    <h2 class="stat-number" data-target="456">0</h2>
                    <p class="mb-0">Produits</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 rounded-4 text-white">
                    <i class="bi bi-truck fs-1 mb-3"></i>
                    <h2 class="stat-number" data-target="3240">0</h2>
                    <p class="mb-0">Livraisons</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Section 5: Formulaires Futuristes -->
    <section class="demo-section">
        <h2 class="demo-title">🎯 Formulaires Futuristes</h2>
        <p class="text-center text-muted mb-5">Champs avec animations et effets de focus</p>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="effect-card">
                    <form>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-success">Nom complet</label>
                            <input type="text" class="form-control" placeholder="Entrez votre nom">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-success">Email</label>
                            <input type="email" class="form-control" placeholder="votre@email.sn">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-success">Message</label>
                            <textarea class="form-control" rows="4" placeholder="Votre message..."></textarea>
                        </div>
                        <button type="button" class="btn btn-success btn-holographic w-100">
                            <i class="bi bi-send-fill"></i> Envoyer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Section 6: Badges Flottants -->
    <section class="demo-section">
        <h2 class="demo-title">🏷️ Badges Animés</h2>
        <p class="text-center text-muted mb-5">Badges avec effet de flottement</p>
        
        <div class="text-center">
            <span class="badge bg-success fs-5 me-2 mb-2">Nouveau 🎉</span>
            <span class="badge bg-warning fs-5 me-2 mb-2">Promo 🔥</span>
            <span class="badge bg-danger fs-5 me-2 mb-2">Urgent ⚡</span>
            <span class="badge bg-info fs-5 me-2 mb-2">Populaire ⭐</span>
            <span class="badge bg-primary fs-5 me-2 mb-2">Bio 🌱</span>
            <span class="badge bg-secondary fs-5 me-2 mb-2">Local 🇸🇳</span>
        </div>
    </section>
    
    <!-- Section 7: Couleurs Sénégalaises -->
    <section class="demo-section">
        <h2 class="demo-title">🇸🇳 Palette Sénégalaise</h2>
        <p class="text-center text-muted mb-5">Les couleurs du drapeau sénégalais</p>
        
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="p-5 rounded-4" style="background: #00853E; color: white;">
                    <h3>Vert</h3>
                    <p class="mb-0">#00853E</p>
                    <p class="small">Couleur primaire</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-5 rounded-4" style="background: #FCD116; color: #333;">
                    <h3>Jaune</h3>
                    <p class="mb-0">#FCD116</p>
                    <p class="small">Couleur secondaire</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-5 rounded-4" style="background: #E31B23; color: white;">
                    <h3>Rouge</h3>
                    <p class="mb-0">#E31B23</p>
                    <p class="small">Couleur accent</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Section 8: Grille d'Images -->
    <section class="demo-section">
        <h2 class="demo-title">🖼️ Galerie Produits</h2>
        <p class="text-center text-muted mb-5">Toutes les images SVG des produits</p>
        
        <div class="row">
            <?php
            $all_products = [
                'tomates.jpg' => 'Tomates',
                'mangues.jpg' => 'Mangues',
                'pasteques.jpg' => 'Pastèques',
                'tapalapa.jpg' => 'Tapalapa',
                'bissap.jpg' => 'Bissap',
                'arachides.jpg' => 'Arachides',
                'beignets.jpg' => 'Beignets',
                'oignons.jpg' => 'Oignons',
                'croissants.jpg' => 'Croissants',
                'pain-chocolat.jpg' => 'Pain Chocolat',
                'gateau-mburu.jpg' => 'Gâteau Mburu',
                'pain-complet.jpg' => 'Pain Complet',
            ];
            
            foreach ($all_products as $image => $name): ?>
                <div class="col-6 col-md-4 col-lg-2 mb-4 fade-in">
                    <div class="card parallax-card h-100 border-0 shadow-sm">
                        <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo $image; ?>" 
                             class="card-img-top" 
                             alt="<?php echo $name; ?>">
                        <div class="card-body p-2 text-center">
                            <small class="fw-bold"><?php echo $name; ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- Section Finale -->
    <section class="text-center py-5">
        <h2 class="demo-title">🎉 Design Ultra-Moderne Prêt !</h2>
        <p class="lead text-muted mb-4">Tous les effets sont maintenant actifs sur votre site Jënd-Jaay</p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <a href="index.php" class="btn btn-success btn-holographic btn-lg px-5">
                <i class="bi bi-house-fill"></i> Retour à l'accueil
            </a>
            <a href="customer/products.php" class="btn btn-warning btn-holographic btn-lg px-5">
                <i class="bi bi-basket-fill"></i> Voir les produits
            </a>
        </div>
    </section>
    
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>






