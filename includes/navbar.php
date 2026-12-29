

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>index.php">
            <i class="bi bi-shop"></i> Jënd-Jaay
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>index.php">
                        <i class="bi bi-house"></i> Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>customer/products.php">
                        <i class="bi bi-grid"></i> Produits
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>apropos.php">
                        <i class="bi bi-info-circle"></i> À Propos
                    </a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <?php if (hasRole('vendor')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>vendor/dashboard.php">
                                <i class="bi bi-speedometer2"></i> Mon Espace Vendeur
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            
            <ul class="navbar-nav">
                <!-- Panier toujours visible -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?php echo BASE_URL; ?>customer/cart.php" title="Panier" style="padding-right: 15px !important;">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count" style="display: none; font-size: 0.65rem; padding: 0.3em 0.5em; min-width: 1.5em; font-weight: 700; background-color: #dc3545 !important; color: white !important; border: 2px solid white !important; box-shadow: 0 2px 8px rgba(0,0,0,0.3) !important; z-index: 1000 !important;">
                            0
                        </span>
                    </a>
                </li>
                <script>
                // Script inline pour mettre à jour le badge panier immédiatement
                (function() {
                    function updateCartBadge() {
                        const cartCountEl = document.getElementById('cart-count');
                        if (!cartCountEl) {
                            console.warn('Badge panier non trouvé');
                            return;
                        }
                        
                        try {
                            const cartData = localStorage.getItem('marche_local_cart');
                            let count = 0;
                            
                            if (cartData) {
                                const items = JSON.parse(cartData);
                                if (Array.isArray(items)) {
                                    count = items.reduce((total, item) => total + (item.quantity || 0), 0);
                                }
                            }
                            
                            // Mettre à jour le texte
                            cartCountEl.textContent = count;
                            
                            // Forcer le style rouge TOUJOURS
                            cartCountEl.style.backgroundColor = '#dc3545';
                            cartCountEl.style.color = 'white';
                            cartCountEl.style.border = '2px solid white';
                            cartCountEl.style.boxShadow = '0 2px 8px rgba(0,0,0,0.3)';
                            cartCountEl.classList.add('bg-danger');
                            cartCountEl.classList.remove('bg-secondary', 'd-none', 'bg-gray');
                            
                            // Afficher ou masquer selon le nombre
                            if (count > 0) {
                                cartCountEl.style.display = 'inline-block';
                                cartCountEl.style.visibility = 'visible';
                                cartCountEl.style.opacity = '1';
                            } else {
                                cartCountEl.style.display = 'none';
                            }
                            
                            console.log('Badge panier mis à jour:', count);
                        } catch (e) {
                            console.error('Erreur mise à jour badge panier:', e);
                        }
                    }
                    
                    // Mettre à jour immédiatement
                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', function() {
                            updateCartBadge();
                            // Mettre à jour plusieurs fois pour être sûr
                            setTimeout(updateCartBadge, 100);
                            setTimeout(updateCartBadge, 500);
                        });
                    } else {
                        updateCartBadge();
                        setTimeout(updateCartBadge, 100);
                        setTimeout(updateCartBadge, 500);
                    }
                    
                    // Mettre à jour après chargement complet
                    window.addEventListener('load', function() {
                        updateCartBadge();
                        setTimeout(updateCartBadge, 200);
                    });
                    
                    // Écouter les changements de localStorage
                    window.addEventListener('storage', updateCartBadge);
                    
                    // Intercepter les modifications de localStorage depuis la même page
                    const originalSetItem = localStorage.setItem;
                    localStorage.setItem = function(key, value) {
                        originalSetItem.apply(this, arguments);
                        if (key === 'marche_local_cart') {
                            setTimeout(updateCartBadge, 50);
                        }
                    };
                    
                    // Exposer la fonction globalement pour mise à jour manuelle
                    window.updateCartBadge = updateCartBadge;
                    
                    // Mettre à jour toutes les 2 secondes (fallback)
                    setInterval(updateCartBadge, 2000);
                })();
                </script>
                
                <?php if (isLoggedIn()): ?>
                    <!-- Menu utilisateur connecté -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (hasRole('customer')): ?>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>customer/orders.php">
                                    <i class="bi bi-bag"></i> Mes Commandes
                                </a></li>
                            <?php endif; ?>
                            <?php if (hasRole('vendor')): ?>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>vendor/profile.php">
                                    <i class="bi bi-person"></i> Mon Profil
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>vendor/products.php">
                                    <i class="bi bi-box"></i> Mes Produits
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>vendor/orders.php">
                                    <i class="bi bi-list-check"></i> Mes Ventes
                                </a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>auth/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Déconnexion
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Icône Connexion compacte -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>auth/login.php" title="Connexion / Inscription">
                            <i class="bi bi-person-circle fs-5"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>




