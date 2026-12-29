/**
 * JavaScript principal pour Marché Local
 * Gestion du panier, interactions UI, etc.
 */

// === Configuration ===
const BASE_URL = window.location.origin + '/marche%20local/';
const CART_STORAGE_KEY = 'marche_local_cart';

// === Classe Cart (Panier) ===
class Cart {
    constructor() {
        this.items = this.loadCart();
        this.updateCartUI();
    }
    
    /**
     * Charge le panier depuis localStorage
     */
    loadCart() {
        const cart = localStorage.getItem(CART_STORAGE_KEY);
        return cart ? JSON.parse(cart) : [];
    }
    
    /**
     * Sauvegarde le panier dans localStorage et synchronise avec la base de données
     */
    saveCart() {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(this.items));
        this.updateCartUI();
        // Synchroniser avec la base de données
        this.syncCart();
    }
    
    /**
     * Synchronise le panier avec la base de données
     */
    async syncCart() {
        try {
            // Préparer les données pour l'API
            const cartData = this.items.map(item => ({
                product_id: item.product_id || item.id,
                quantity: item.quantity
            }));
            
            // Utiliser un chemin relatif depuis la racine du site
            const apiUrl = BASE_URL.replace(/\/$/, '') + '/api/sync_cart.php';
            
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    items: cartData
                })
            });
            
            const result = await response.json();
            if (!result.success) {
                console.warn('Erreur de synchronisation du panier:', result.message);
            }
        } catch (error) {
            // Ne pas bloquer l'utilisateur en cas d'erreur de synchronisation
            console.warn('Erreur de synchronisation du panier:', error);
        }
    }
    
    /**
     * Ajoute un produit au panier
     */
    addItem(product) {
        const existingItem = this.items.find(item => item.id === product.id);
        
        if (existingItem) {
            existingItem.quantity += product.quantity || 1;
        } else {
            this.items.push({
                id: product.id,
                product_id: product.id, // Ajout pour compatibilité avec Order.php
                name: product.name,
                price: product.price,
                quantity: product.quantity || 1,
                image: product.image,
                vendor_id: product.vendor_id
            });
        }
        
        this.saveCart();
        this.showNotification('Produit ajouté au panier !', 'success');
        
        // Forcer la mise à jour du badge immédiatement
        setTimeout(() => {
            this.updateCartUI();
            if (typeof window.updateCartBadge === 'function') {
                window.updateCartBadge();
            }
        }, 50);
    }
    
    /**
     * Met à jour la quantité d'un produit
     */
    updateQuantity(productId, quantity) {
        const item = this.items.find(item => item.id === productId);
        
        if (item) {
            item.quantity = parseInt(quantity);
            
            if (item.quantity <= 0) {
                this.removeItem(productId);
            } else {
                this.saveCart();
            }
        }
    }
    
    /**
     * Retire un produit du panier
     */
    removeItem(productId) {
        this.items = this.items.filter(item => item.id !== productId);
        this.saveCart();
        this.showNotification('Produit retiré du panier', 'info');
    }
    
    /**
     * Vide le panier
     */
    clear() {
        this.items = [];
        this.saveCart();
    }
    
    /**
     * Calcule le total du panier
     */
    getTotal() {
        return this.items.reduce((total, item) => {
            return total + (parseFloat(item.price) * item.quantity);
        }, 0);
    }
    
    /**
     * Compte le nombre d'articles
     */
    getItemCount() {
        return this.items.reduce((count, item) => count + item.quantity, 0);
    }
    
    /**
     * Met à jour l'interface du panier
     */
    updateCartUI() {
        const cartCountElement = document.getElementById('cart-count');
        if (cartCountElement) {
            const count = this.getItemCount();
            cartCountElement.textContent = count;
            
            // Forcer le style rouge
            cartCountElement.style.backgroundColor = '#dc3545';
            cartCountElement.style.color = 'white';
            cartCountElement.classList.add('bg-danger');
            cartCountElement.classList.remove('bg-secondary', 'd-none', 'bg-gray');
            
            // Afficher le badge en rouge seulement s'il y a des produits
            if (count > 0) {
                cartCountElement.style.display = 'inline-block';
                cartCountElement.style.visibility = 'visible';
                cartCountElement.style.opacity = '1';
            } else {
                cartCountElement.style.display = 'none';
                cartCountElement.style.visibility = 'hidden';
            }
        }
        
        // Appeler aussi la fonction globale si elle existe
        if (typeof window.updateCartBadge === 'function') {
            window.updateCartBadge();
        }
    }
    
    /**
     * Affiche une notification
     */
    showNotification(message, type = 'info') {
        // Créer l'élément de notification
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 80px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Retirer automatiquement après 3 secondes
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
}

// === Instance globale du panier ===
const cart = new Cart();

// === Fonction pour ajouter au panier ===
function addToCart(productId, productName, productPrice, productImage, vendorId) {
    cart.addItem({
        id: productId,
        product_id: productId, // Ajout pour compatibilité avec Order.php
        name: productName,
        price: productPrice,
        image: productImage,
        vendor_id: vendorId,
        quantity: 1
    });
}

// === Validation de formulaire ===
function validateForm(formId) {
    const form = document.getElementById(formId);
    
    if (!form) return false;
    
    form.addEventListener('submit', function(e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        form.classList.add('was-validated');
    });
}

// === Preview d'image avant upload ===
function previewImage(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    
    if (file && preview) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="img-fluid">`;
        }
        
        reader.readAsDataURL(file);
    }
}

// === Confirmation de suppression ===
function confirmDelete(message = 'Êtes-vous sûr de vouloir supprimer cet élément ?') {
    return confirm(message);
}

// === Format de prix ===
function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price) + ' FCFA';
}

// === Recherche de produits en temps réel ===
let searchTimeout;
function searchProducts(query) {
    clearTimeout(searchTimeout);
    
    searchTimeout = setTimeout(() => {
        // Rediriger vers la page de produits avec le paramètre de recherche
        window.location.href = BASE_URL + 'customer/products.php?search=' + encodeURIComponent(query);
    }, 500);
}

// === Filtrage par catégorie ===
function filterByCategory(category) {
    window.location.href = BASE_URL + 'customer/products.php?category=' + encodeURIComponent(category);
}

// === Animation au scroll ===
function animateOnScroll() {
    const elements = document.querySelectorAll('.fade-in');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });
    
    elements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'all 0.5s ease';
        observer.observe(element);
    });
}

// === Fonction pour afficher les détails du produit ===
let currentProductData = null;

function showProductDetails(productId, productName, productPrice, productImage, vendorId, productCategory, productStock, productDescription, vendorName) {
    // Stocker les données du produit
    currentProductData = {
        id: productId,
        name: productName,
        price: productPrice,
        image: productImage,
        vendor_id: vendorId,
        category: productCategory,
        stock: productStock,
        description: productDescription || 'Aucune description disponible.',
        vendor_name: vendorName || null
    };
    
    // Remplir la modal
    document.getElementById('modal-product-name').textContent = productName;
    document.getElementById('modal-product-price').textContent = formatPrice(productPrice);
    document.getElementById('modal-product-category').textContent = productCategory || 'Non catégorisé';
    document.getElementById('modal-product-stock').textContent = productStock;
    document.getElementById('modal-product-stock').className = productStock > 0 ? 'badge bg-success' : 'badge bg-danger';
    document.getElementById('modal-product-description').textContent = productDescription || 'Aucune description disponible.';
    
    // Image - utiliser BASE_URL
    const imageUrl = productImage ? 
        BASE_URL + `assets/images/products/${productImage}` : 
        BASE_URL + `assets/images/no-image.jpg`;
    document.getElementById('modal-product-image').src = imageUrl;
    document.getElementById('modal-product-image').alt = productName;
    
    // Vendeur
    const vendorContainer = document.getElementById('modal-product-vendor-container');
    if (vendorName) {
        document.getElementById('modal-product-vendor').textContent = vendorName;
        vendorContainer.style.display = 'block';
    } else {
        vendorContainer.style.display = 'none';
    }
    
    // Bouton ajouter au panier
    const addBtn = document.getElementById('modal-add-to-cart-btn');
    if (productStock > 0) {
        addBtn.disabled = false;
        addBtn.className = 'btn btn-success btn-lg';
        addBtn.innerHTML = '<i class="bi bi-cart-plus"></i> Ajouter au panier';
    } else {
        addBtn.disabled = true;
        addBtn.className = 'btn btn-secondary btn-lg';
        addBtn.innerHTML = '<i class="bi bi-x-circle"></i> Indisponible';
    }
    
    // Ouvrir la modal
    const modalElement = document.getElementById('productModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
}

function addToCartFromModal() {
    if (currentProductData && currentProductData.stock > 0) {
        addToCart(
            currentProductData.id,
            currentProductData.name,
            currentProductData.price,
            currentProductData.image,
            currentProductData.vendor_id
        );
        
        // Fermer la modal
        const modalElement = document.getElementById('productModal');
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
    }
}

// Exposer les fonctions globalement
window.showProductDetails = showProductDetails;
window.addToCartFromModal = addToCartFromModal;

// === Initialisation au chargement de la page ===
document.addEventListener('DOMContentLoaded', function() {
    // Mettre à jour le compteur du panier
    if (typeof cart !== 'undefined' && cart.updateCartUI) {
        cart.updateCartUI();
    }
    
    // Forcer la mise à jour après un court délai pour s'assurer que le DOM est prêt
    setTimeout(function() {
        if (typeof cart !== 'undefined' && cart.updateCartUI) {
            cart.updateCartUI();
        }
    }, 100);
    
    // Activer les tooltips Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Animations au scroll
    animateOnScroll();
    
    // Fermer automatiquement les alerts après 5 secondes
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});

// === Gestion des erreurs globales ===
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript:', e.error);
});

// === Export pour utilisation dans d'autres scripts ===
window.Cart = Cart;
window.cart = cart;
window.addToCart = addToCart;
window.formatPrice = formatPrice;
window.confirmDelete = confirmDelete;
window.previewImage = previewImage;
window.searchProducts = searchProducts;
window.filterByCategory = filterByCategory;




