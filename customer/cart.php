<?php
/**
 * Panier d'achat
 */
require_once __DIR__ . '/../config/config.php';

// Pas de vérification de connexion - les invités peuvent commander
$page_title = "Mon Panier";
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-5">
                <i class="bi bi-cart3"></i> Mon Panier
            </h1>
            <p class="text-muted">Vérifiez vos articles avant de passer commande</p>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Le panier est géré par JavaScript -->
            <div id="cart-items-container">
                <!-- Les articles seront chargés ici via JavaScript -->
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Récapitulatif de la commande -->
            <div class="card shadow sticky-top" style="top: 20px;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt"></i> Récapitulatif
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total:</span>
                        <strong id="cart-subtotal">0 FCFA</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Frais de livraison:</span>
                        <strong id="cart-shipping">Gratuit</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-success fs-4" id="cart-total">0 FCFA</strong>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="checkout.php" class="btn btn-success btn-lg" id="checkout-btn" disabled>
                            <i class="bi bi-credit-card"></i> Commander
                        </a>
                        <a href="products.php" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left"></i> Continuer mes achats
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Charger et afficher le panier
function loadCart() {
    const items = cart.items;
    const container = document.getElementById('cart-items-container');
    
    if (items.length === 0) {
        container.innerHTML = `
            <div class="alert alert-info text-center">
                <i class="bi bi-cart-x fs-1"></i>
                <h4 class="mt-3">Votre panier est vide</h4>
                <p>Commencez vos achats dès maintenant !</p>
                <a href="products.php" class="btn btn-success">
                    <i class="bi bi-grid"></i> Voir les produits
                </a>
            </div>
        `;
        document.getElementById('checkout-btn').setAttribute('disabled', 'disabled');
        return;
    }
    
    let html = '';
    items.forEach(item => {
        html += `
            <div class="cart-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        ${item.image ? 
                            `<img src="<?php echo BASE_URL; ?>assets/images/products/${item.image}" 
                                  alt="${item.name}" class="img-fluid rounded">` :
                            `<div class="bg-light p-4 rounded text-center">
                                <i class="bi bi-image text-muted fs-1"></i>
                            </div>`
                        }
                    </div>
                    <div class="col-md-4">
                        <h5>${item.name}</h5>
                        <p class="text-muted mb-0">${formatPrice(item.price)} / unité</p>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="updateCartQuantity(${item.id}, ${item.quantity - 1})">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number" class="form-control text-center" 
                                   value="${item.quantity}" min="1"
                                   onchange="updateCartQuantity(${item.id}, this.value)">
                            <button class="btn btn-outline-secondary" type="button"
                                    onclick="updateCartQuantity(${item.id}, ${item.quantity + 1})">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <strong>${formatPrice(item.price * item.quantity)}</strong>
                    </div>
                    <div class="col-md-1 text-end">
                        <button class="btn btn-sm btn-danger" 
                                onclick="removeCartItem(${item.id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
    
    // Activer le bouton de commande
    document.getElementById('checkout-btn').removeAttribute('disabled');
    
    // Mettre à jour les totaux
    updateCartSummary();
}

// Mettre à jour la quantité
function updateCartQuantity(productId, quantity) {
    cart.updateQuantity(productId, parseInt(quantity));
    loadCart();
}

// Retirer un article
function removeCartItem(productId) {
    if (confirm('Voulez-vous retirer cet article du panier ?')) {
        cart.removeItem(productId);
        loadCart();
    }
}

// Mettre à jour le récapitulatif
function updateCartSummary() {
    const total = cart.getTotal();
    document.getElementById('cart-subtotal').textContent = formatPrice(total);
    document.getElementById('cart-total').textContent = formatPrice(total);
}

// Charger au démarrage
document.addEventListener('DOMContentLoaded', loadCart);
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>




