    </main>
    
    <!-- Footer -->
    <?php if (strpos($_SERVER['PHP_SELF'], '/admin/') === false): ?>
    <footer class="bg-dark text-white mt-5">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="bi bi-shop"></i> Jënd-Jaay</h5>
                    <p>Plateforme sénégalaise connectant producteurs locaux et consommateurs. Soutenons notre économie locale ! 🇸🇳</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Liens Rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>index.php" class="text-white-50 text-decoration-none">Accueil</a></li>
                        <li><a href="<?php echo BASE_URL; ?>customer/products.php" class="text-white-50 text-decoration-none">Produits</a></li>
                        <li><a href="<?php echo BASE_URL; ?>auth/vendor_register.php" class="text-white-50 text-decoration-none">Devenir Vendeur</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="<?php echo BASE_URL; ?>customer/orders.php" class="text-white-50 text-decoration-none">Mes Commandes</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-envelope"></i> contact@jendjaay.sn</li>
                        <li><i class="bi bi-telephone"></i> +221 77 123 45 67</li>
                        <li><i class="bi bi-geo-alt"></i> Dakar, Sénégal 🇸🇳</li>
                    </ul>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-whatsapp fs-4"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Jënd-Jaay. Une plateforme sénégalaise pour une agriculture proche de vous. | <small>Fait au Sénégal avec ❤️ 🇸🇳</small></p>
            </div>
        </div>
    </footer>
    <?php endif; ?>
    
    <!-- Modal Détails Produit -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="productModalLabel">
                        <i class="bi bi-box-seam"></i> Détails du Produit
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <img id="modal-product-image" src="" alt="" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <h3 id="modal-product-name" class="mb-3"></h3>
                            <div class="mb-3">
                                <span id="modal-product-category" class="badge bg-success fs-6"></span>
                            </div>
                            <div class="mb-3">
                                <h4 class="text-success mb-2" id="modal-product-price"></h4>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1"><strong><i class="bi bi-box-seam"></i> Stock:</strong> 
                                    <span id="modal-product-stock" class="badge"></span>
                                </p>
                            </div>
                            <div class="mb-3" id="modal-product-vendor-container" style="display: none;">
                                <p class="mb-1"><strong><i class="bi bi-shop"></i> Vendeur:</strong> 
                                    <span id="modal-product-vendor"></span>
                                </p>
                            </div>
                            <div class="mb-3" id="modal-product-description-container">
                                <p class="mb-1"><strong><i class="bi bi-info-circle"></i> Description:</strong></p>
                                <p id="modal-product-description" class="text-muted"></p>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-success btn-lg" id="modal-add-to-cart-btn" onclick="addToCartFromModal()">
                                    <i class="bi bi-cart-plus"></i> Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo BASE_URL; ?>assets/js/main.js?v=<?php echo time(); ?>"></script>
    
    <!-- Ultra-Modern JS 2026 - Dernière Génération -->
    <script src="<?php echo BASE_URL; ?>assets/js/ultra-modern.js?v=<?php echo time(); ?>"></script>
    
    <!-- Script pour forcer la mise à jour du badge panier -->
    <script>
        // Double vérification pour s'assurer que le badge est mis à jour
        window.addEventListener('load', function() {
            if (typeof cart !== 'undefined' && cart.updateCartUI) {
                cart.updateCartUI();
            }
        });
    </script>
    
    <?php if (isset($extra_js)): ?>
        <?php echo $extra_js; ?>
    <?php endif; ?>
</body>
</html>




