<?php
/**
 * Page de démonstration du nouveau design
 */
require_once __DIR__ . '/config/config.php';

$page_title = "Démonstration du Design";
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-5 mb-5">
    <!-- Titre de démo -->
    <div class="text-center mb-5">
        <h1 class="gradient-text display-3 fw-bold">🎨 Nouveau Design Jënd-Jaay</h1>
        <p class="lead">Découvrez tous les effets visuels modernes</p>
        <div class="decorative-line"></div>
    </div>

    <!-- Démonstration des couleurs -->
    <section class="mb-5">
        <h2 class="mb-4">🇸🇳 Couleurs du Sénégal</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card text-white" style="background: var(--gradient-primary);">
                    <div class="card-body text-center p-5">
                        <h3>💚 Vert</h3>
                        <p>#00853E</p>
                        <small>Couleur principale</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-dark" style="background: var(--gradient-gold);">
                    <div class="card-body text-center p-5">
                        <h3>💛 Jaune</h3>
                        <p>#FCD116</p>
                        <small>Couleur accent</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-white" style="background: var(--gradient-sunset);">
                    <div class="card-body text-center p-5">
                        <h3>❤️ Rouge</h3>
                        <p>#E31B23</p>
                        <small>Couleur accent</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Démonstration des boutons -->
    <section class="mb-5">
        <h2 class="mb-4">✨ Boutons Modernes</h2>
        <div class="d-flex gap-3 flex-wrap">
            <button class="btn btn-success btn-lg">
                <i class="bi bi-cart-plus"></i> Ajouter au panier
            </button>
            <button class="btn btn-warning btn-lg">
                <i class="bi bi-star"></i> Favori
            </button>
            <button class="btn btn-danger btn-lg">
                <i class="bi bi-heart"></i> J'aime
            </button>
            <button class="btn btn-primary btn-lg">
                <i class="bi bi-share"></i> Partager
            </button>
        </div>
    </section>

    <!-- Démonstration des cards -->
    <section class="mb-5">
        <h2 class="mb-4">🎴 Cards avec Effets 3D</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card product-card card-3d h-100">
                    <span class="badge bg-success">Nouveau</span>
                    <div class="card-img-top bg-success d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-star fs-1 text-white"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Produit Premium</h5>
                        <p class="card-text">Survolez pour voir l'effet 3D et le zoom !</p>
                        <p class="product-price">5 000 FCFA</p>
                        <button class="btn btn-success w-100">Acheter</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card product-card color-shadow h-100">
                    <span class="badge bg-warning text-dark notification-badge">Promo</span>
                    <div class="card-img-top bg-warning d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-lightning fs-1 text-white"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Offre Spéciale</h5>
                        <p class="card-text">Badge animé avec rebond !</p>
                        <p class="product-price">3 500 FCFA</p>
                        <button class="btn btn-warning w-100">Profiter</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card product-card animated-border h-100">
                    <span class="badge bg-danger heartbeat">Hot</span>
                    <div class="card-img-top bg-danger d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-fire fs-1 text-white"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Tendance</h5>
                        <p class="card-text">Bordure animée et badge pulsant !</p>
                        <p class="product-price">2 000 FCFA</p>
                        <button class="btn btn-danger w-100">Découvrir</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Démonstration des stats -->
    <section class="mb-5">
        <h2 class="mb-4">📊 Stats Dashboard</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-value">1,234</div>
                            <div class="stat-label">Produits</div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card warning">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-value">567</div>
                            <div class="stat-label">Commandes</div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-value">89</div>
                            <div class="stat-label">Vendeurs</div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-shop"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card danger">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-value">2.5M</div>
                            <div class="stat-label">FCFA</div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Démonstration des alertes -->
    <section class="mb-5">
        <h2 class="mb-4">🚨 Messages d'Alerte</h2>
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> <strong>Succès !</strong> Votre commande a été validée avec succès.
        </div>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> <strong>Attention !</strong> Stock limité sur ce produit.
        </div>
        <div class="alert alert-danger">
            <i class="bi bi-x-circle"></i> <strong>Erreur !</strong> Une erreur est survenue lors du paiement.
        </div>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> <strong>Info !</strong> Livraison gratuite dès 10 000 FCFA.
        </div>
    </section>

    <!-- Démonstration des badges -->
    <section class="mb-5">
        <h2 class="mb-4">🏷️ Badges Animés</h2>
        <div class="d-flex gap-3 flex-wrap">
            <span class="badge bg-success fs-5">Nouveau</span>
            <span class="badge bg-warning text-dark fs-5 notification-badge">Promo -50%</span>
            <span class="badge bg-danger fs-5 heartbeat">Hot 🔥</span>
            <span class="badge bg-primary fs-5">Best Seller</span>
            <span class="badge bg-info fs-5 wave">Populaire</span>
        </div>
    </section>

    <!-- Démonstration formulaire -->
    <section class="mb-5">
        <h2 class="mb-4">📝 Formulaires Modernes</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <form>
                            <div class="mb-3">
                                <label for="demo-name" class="form-label">
                                    <i class="bi bi-person"></i> Votre Nom
                                </label>
                                <input type="text" class="form-control" id="demo-name" placeholder="Ex: Abdoulaye Diop">
                            </div>
                            <div class="mb-3">
                                <label for="demo-email" class="form-label">
                                    <i class="bi bi-envelope"></i> Email
                                </label>
                                <input type="email" class="form-control" id="demo-email" placeholder="votre@email.sn">
                            </div>
                            <div class="mb-3">
                                <label for="demo-select" class="form-label">
                                    <i class="bi bi-list"></i> Catégorie
                                </label>
                                <select class="form-select" id="demo-select">
                                    <option>Fruits</option>
                                    <option>Légumes</option>
                                    <option>Épicerie</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Envoyer</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-info">
                    <h5>✨ Testez les effets !</h5>
                    <ul>
                        <li>Cliquez dans un champ → Effet de soulèvement</li>
                        <li>Survolez les inputs → Bordure colorée</li>
                        <li>Labels colorés en vert</li>
                        <li>Ombre colorée au focus</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Instructions -->
    <section class="mb-5">
        <div class="card shadow-lg animated-border">
            <div class="card-body p-5 text-center">
                <h3 class="gradient-text mb-4">🎉 Tous les Effets Sont Activés !</h3>
                <p class="lead mb-4">
                    Survolez, cliquez, scrollez pour voir toutes les animations !
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="index.php" class="btn btn-success btn-lg">
                        <i class="bi bi-house"></i> Retour à l'accueil
                    </a>
                    <a href="customer/products.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-grid"></i> Voir le catalogue
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

