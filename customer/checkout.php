<?php
/**
 * Page de commande - Checkout
 */
require_once __DIR__ . '/../config/config.php';

// Pas de vérification de connexion - les invités peuvent commander

// Traitement de la commande
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    $cart_data = $_POST['cart_data'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    // Informations du client (invité ou connecté)
    $customer_name = $_POST['customer_name'] ?? '';
    $customer_phone = $_POST['customer_phone'] ?? '';
    $customer_address = $_POST['customer_address'] ?? '';
    $customer_email = $_POST['customer_email'] ?? '';
    
    if (!verifyCSRFToken($csrf_token)) {
        $_SESSION['error'] = "Token de sécurité invalide.";
    } elseif (empty($cart_data)) {
        $_SESSION['error'] = "Votre panier est vide.";
    } elseif (empty($payment_method)) {
        $_SESSION['error'] = "Veuillez sélectionner un mode de paiement.";
    } elseif (empty($customer_name) || empty($customer_phone) || empty($customer_address)) {
        $_SESSION['error'] = "Veuillez remplir toutes vos informations de contact.";
    } else {
        try {
            $db = new Database();
            $pdo = $db->connect();
            
            if ($pdo) {
                $cart_items = json_decode($cart_data, true);
                
                if (empty($cart_items)) {
                    $_SESSION['error'] = "Votre panier est vide.";
                } else {
                    // Calculer le total
                    $total = 0;
                    foreach ($cart_items as $item) {
                        $total += $item['price'] * $item['quantity'];
                    }
                    
                    // Créer la commande (avec user_id ou en tant qu'invité)
                    $orderModel = new Order($pdo);
                    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
                    
                    // Données client (invité ou connecté qui saisit ses infos)
                    $customer_info = [
                        'name' => $customer_name,
                        'phone' => $customer_phone,
                        'address' => $customer_address,
                        'email' => $customer_email
                    ];
                    
                    $order_id = $orderModel->create($user_id, $cart_items, $total, $customer_info);
                    
                    if ($order_id) {
                        // Traiter le paiement
                        $paymentModel = new Payment($pdo);
                        $payment_result = $paymentModel->processPayment($order_id, $payment_method, $total);
                        
                        if ($payment_result['success']) {
                            $_SESSION['success'] = "Commande passée avec succès ! Numéro de commande: #" . $order_id;
                            // Rediriger vers la page de confirmation
                            ?>
                            <script>
                                localStorage.removeItem('<?php echo CART_STORAGE_KEY; ?>');
                                window.location.href = '<?php echo BASE_URL; ?>customer/orders.php?success=<?php echo $order_id; ?>';
                            </script>
                            <?php
                            exit;
                        } else {
                            $_SESSION['error'] = "Erreur lors du paiement: " . $payment_result['message'];
                        }
                    } else {
                        $_SESSION['error'] = "Erreur lors de la création de la commande. Vérifiez les stocks.";
                    }
                }
            } else {
                $_SESSION['error'] = "Erreur de connexion à la base de données.";
            }
        } catch (Exception $e) {
            error_log("Erreur checkout: " . $e->getMessage());
            $_SESSION['error'] = "Une erreur est survenue lors de la commande.";
        }
    }
}

$page_title = "Finaliser ma Commande";

// Récupérer les informations de l'utilisateur connecté si disponible
$user_info = null;
if (isLoggedIn()) {
    try {
        $db = new Database();
        $pdo = $db->connect();
        if ($pdo) {
            $userModel = new User($pdo);
            $user_info = $userModel->getById($_SESSION['user_id']);
        }
    } catch (Exception $e) {
        error_log("Erreur récupération utilisateur: " . $e->getMessage());
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-5">
                <i class="bi bi-credit-card"></i> Finaliser ma Commande
            </h1>
            <p class="text-muted">Dernière étape avant de valider votre commande</p>
        </div>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-bag-check"></i> Récapitulatif de la Commande
                    </h5>
                </div>
                <div class="card-body">
                    <div id="checkout-items">
                        <!-- Articles chargés via JavaScript -->
                    </div>
                </div>
            </div>
            
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-credit-card"></i> Finaliser la Commande
                    </h5>
                </div>
                <div class="card-body">
                    <div id="checkout-errors" class="alert alert-danger d-none" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Erreurs de validation :</strong>
                        <ul id="checkout-errors-list" class="mb-0 mt-2"></ul>
                    </div>
                    
                    <form method="POST" id="checkoutForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="cart_data" id="cart_data">
                        
                        <!-- Formulaire pour tous les clients (invités ou connectés) -->
                        <div class="card shadow-sm mb-4 <?php echo isLoggedIn() ? 'border-primary' : 'border-warning'; ?>">
                            <div class="card-header <?php echo isLoggedIn() ? 'bg-primary text-white' : 'bg-warning text-dark'; ?>">
                                <h6 class="mb-0">
                                    <i class="bi bi-person-fill"></i> Vos Informations de Livraison
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if (!isLoggedIn()): ?>
                                <div class="alert alert-info mb-3">
                                    <i class="bi bi-info-circle"></i> Vous commandez en tant qu'<strong>invité</strong>. 
                                    <a href="<?php echo BASE_URL; ?>auth/register.php" class="alert-link">Créer un compte</a> pour suivre vos commandes.
                                </div>
                                <?php else: ?>
                                <div class="alert alert-primary mb-3">
                                    <i class="bi bi-info-circle"></i> Vous êtes connecté en tant que <strong><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></strong>. 
                                    Vous pouvez modifier vos informations de livraison ci-dessous.
                                </div>
                                <?php endif; ?>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="customer_name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" 
                                               required placeholder="Ex: Amadou Diallo" autocomplete="name"
                                               value="">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="customer_phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="customer_phone" name="customer_phone" 
                                               required placeholder="Ex: 77 123 45 67" autocomplete="tel">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="customer_email" class="form-label">Email <?php echo isLoggedIn() ? '' : '(optionnel)'; ?></label>
                                        <input type="email" class="form-control" id="customer_email" name="customer_email" 
                                               <?php echo isLoggedIn() ? 'required' : ''; ?> 
                                               placeholder="Ex: exemple@email.com" autocomplete="email"
                                               value="<?php echo htmlspecialchars($user_info['email'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="customer_address" class="form-label">Adresse de livraison <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="customer_address" name="customer_address" 
                                                  rows="3" required 
                                                  placeholder="Ex: Cité Keur Gorgui, Villa n°25, Dakar" autocomplete="street-address"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="mb-3"><i class="bi bi-credit-card"></i> Mode de Paiement</h6>
                        
                        <div class="alert alert-info mb-3">
                            <i class="bi bi-info-circle"></i> <strong>Mode Démo:</strong> Les paiements sont simulés dans cette version de démonstration.
                        </div>
                        
                        <div class="mb-3" id="payment-methods-container">
                            <div class="payment-option mb-3 p-3 border rounded" data-payment="orange_money" style="cursor: pointer; transition: all 0.3s;">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="payment_orange" value="orange_money" required style="cursor: pointer; width: 20px; height: 20px;">
                                <label class="form-check-label ms-2" for="payment_orange" style="cursor: pointer; font-size: 1.1rem;">
                                    <i class="bi bi-phone"></i> Orange Money 🇸🇳
                                </label>
                            </div>
                            <div class="payment-option mb-3 p-3 border rounded" data-payment="wave" style="cursor: pointer; transition: all 0.3s;">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="payment_wave" value="wave" style="cursor: pointer; width: 20px; height: 20px;">
                                <label class="form-check-label ms-2" for="payment_wave" style="cursor: pointer; font-size: 1.1rem;">
                                    <i class="bi bi-wallet2"></i> Wave
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms" style="cursor: pointer;">
                                J'accepte les <a href="#" id="terms-link">conditions générales de vente</a>
                            </label>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg" id="submit-btn">
                                <i class="bi bi-check-circle"></i> Valider ma Commande
                            </button>
                            <a href="cart.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Retour au panier
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow sticky-top" style="top: 20px;">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt"></i> Total
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total:</span>
                        <strong id="summary-subtotal">0 FCFA</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Frais de livraison:</span>
                        <strong>Gratuit</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total à payer:</strong>
                        <strong class="text-success fs-4" id="summary-total">0 FCFA</strong>
                    </div>
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-truck"></i> <small>Livraison gratuite pour toutes les commandes</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-option {
    position: relative;
}
.payment-option:hover {
    background-color: #f8f9fa !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
}
.payment-option.selected {
    background-color: #d4edda !important;
    border-color: #28a745 !important;
    border-width: 2px !important;
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3) !important;
}
.payment-option input[type="radio"] {
    margin-top: 0.25rem;
}

/* FORCER l'interactivité de TOUS les champs de formulaire */
#checkoutForm,
#checkoutForm *,
#checkoutForm input,
#checkoutForm textarea,
#checkoutForm select,
#checkoutForm button {
    pointer-events: auto !important;
    user-select: text !important;
    -webkit-user-select: text !important;
    -moz-user-select: text !important;
    -ms-user-select: text !important;
}

.form-control,
.form-control:focus,
.form-control:active,
input[type="text"],
input[type="tel"],
input[type="email"],
input[type="text"]:focus,
input[type="tel"]:focus,
input[type="email"]:focus,
textarea,
textarea:focus {
    pointer-events: auto !important;
    z-index: 10000 !important;
    position: relative !important;
    user-select: text !important;
    -webkit-user-select: text !important;
    -moz-user-select: text !important;
    -ms-user-select: text !important;
    cursor: text !important;
    background-color: #fff !important;
}

/* S'assurer qu'aucun overlay ne bloque */
.card,
.card-body,
.card-header {
    pointer-events: none !important;
}

.card input,
.card textarea,
.card select,
.card button,
.card label {
    pointer-events: auto !important;
}

/* Styles pour les champs en erreur */
.form-control.is-invalid, .form-check-input.is-invalid {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
}

/* Désactiver tout overlay qui pourrait bloquer */
.spinner-overlay {
    display: none !important;
}
</style>

<script>
// Gérer la sélection visuelle des modes de paiement
document.addEventListener('DOMContentLoaded', function() {
    const paymentOptions = document.querySelectorAll('.payment-option');
    const radioInputs = document.querySelectorAll('input[name="payment_method"]');
    
    // Fonction pour mettre à jour la sélection visuelle
    function updateSelection(selectedRadio) {
        // Retirer la classe selected de tous les conteneurs
        paymentOptions.forEach(option => {
            option.classList.remove('selected');
        });
        
        // Ajouter la classe selected au conteneur de l'option sélectionnée
        if (selectedRadio && selectedRadio.checked) {
            const container = selectedRadio.closest('.payment-option');
            if (container) {
                container.classList.add('selected');
            }
        }
    }
    
    // Écouter les changements sur les radio buttons
    radioInputs.forEach(radio => {
        radio.addEventListener('change', function() {
            updateSelection(this);
        });
        
        // Vérifier si déjà sélectionné au chargement
        if (radio.checked) {
            updateSelection(radio);
        }
    });
    
    // Permettre de cliquer sur tout le conteneur pour sélectionner
    paymentOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            // Ne pas déclencher si on clique directement sur le radio, le label, ou un input/textarea
            if (e.target.type !== 'radio' && 
                e.target.tagName !== 'LABEL' && 
                e.target.tagName !== 'I' &&
                e.target.tagName !== 'INPUT' &&
                e.target.tagName !== 'TEXTAREA' &&
                !e.target.closest('input') &&
                !e.target.closest('textarea')) {
                const radio = this.querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change'));
                }
            }
        });
    });
});

// Charger le panier pour checkout
function loadCheckout() {
    const items = cart.items;
    
    if (items.length === 0) {
        window.location.href = 'cart.php';
        return;
    }
    
    // Remplir le champ cart_data
    document.getElementById('cart_data').value = JSON.stringify(items);
    
    // Afficher les items
    let html = '<div class="table-responsive"><table class="table">';
    html += '<thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Total</th></tr></thead><tbody>';
    
    let total = 0;
    items.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        html += `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        ${item.image ? 
                            `<img src="<?php echo BASE_URL; ?>assets/images/products/${item.image}" 
                                  style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" class="me-2">` :
                            ''
                        }
                        <span>${item.name}</span>
                    </div>
                </td>
                <td>${formatPrice(item.price)}</td>
                <td>${item.quantity}</td>
                <td><strong>${formatPrice(itemTotal)}</strong></td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    document.getElementById('checkout-items').innerHTML = html;
    
    // Mettre à jour les totaux
    document.getElementById('summary-subtotal').textContent = formatPrice(total);
    document.getElementById('summary-total').textContent = formatPrice(total);
}

// Charger au démarrage
document.addEventListener('DOMContentLoaded', function() {
    loadCheckout();
    
    // FORCER l'interactivité de tous les champs de formulaire
    setTimeout(function() {
        const formFields = document.querySelectorAll('#checkoutForm input, #checkoutForm textarea, #checkoutForm select');
        formFields.forEach(function(field) {
            // Forcer les propriétés d'interactivité
            field.style.pointerEvents = 'auto';
            field.style.userSelect = 'text';
            field.style.cursor = 'text';
            field.style.zIndex = '10000';
            field.style.position = 'relative';
            field.removeAttribute('readonly');
            field.removeAttribute('disabled');
            
            // S'assurer que le champ peut recevoir le focus
            field.addEventListener('click', function(e) {
                e.stopPropagation();
                this.focus();
            }, true);
            
            field.addEventListener('mousedown', function(e) {
                e.stopPropagation();
            }, true);
            
            field.addEventListener('focus', function(e) {
                e.stopPropagation();
                this.style.outline = '2px solid #0d6efd';
            });
        });
        
        // Désactiver pointer-events sur les conteneurs parents
        const cards = document.querySelectorAll('.card');
        cards.forEach(function(card) {
            if (card.querySelector('#checkoutForm')) {
                card.style.pointerEvents = 'none';
            }
        });
        
        // Réactiver pointer-events sur les éléments interactifs
        const interactiveElements = document.querySelectorAll('.card input, .card textarea, .card select, .card button, .card label, .card a');
        interactiveElements.forEach(function(el) {
            el.style.pointerEvents = 'auto';
        });
        
        console.log('Champs de formulaire activés:', formFields.length);
    }, 100);
});

// Cacher les erreurs quand l'utilisateur modifie les champs
document.addEventListener('DOMContentLoaded', function() {
    const errorContainer = document.getElementById('checkout-errors');
    const formFields = document.querySelectorAll('#checkoutForm input, #checkoutForm textarea, #checkoutForm select');
    
    formFields.forEach(field => {
        field.addEventListener('input', function() {
            // Retirer la classe is-invalid
            this.classList.remove('is-invalid');
            
            // Cacher la zone d'erreur si tous les champs sont valides
            if (errorContainer && !document.querySelector('#checkoutForm .is-invalid')) {
                errorContainer.classList.add('d-none');
            }
        });
        
        field.addEventListener('change', function() {
            this.classList.remove('is-invalid');
        });
    });
});

// Gérer le clic sur le lien des conditions
document.addEventListener('DOMContentLoaded', function() {
    const termsLink = document.getElementById('terms-link');
    const termsCheckbox = document.getElementById('terms');
    
    if (termsLink && termsCheckbox) {
        termsLink.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            // Cocher/décocher la checkbox
            termsCheckbox.checked = !termsCheckbox.checked;
            // Déclencher l'événement change pour la validation
            termsCheckbox.dispatchEvent(new Event('change'));
            return false;
        });
    }
});

// Validation du formulaire
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let errors = [];
    let isValid = true;
    
    // Vérifier le panier
    const cartData = document.getElementById('cart_data').value;
    if (!cartData || cartData === '[]' || cartData === '') {
        errors.push('Votre panier est vide. Veuillez ajouter des produits.');
        isValid = false;
    }
    
    // Vérifier les informations client (tous les clients)
    const customerNameField = document.getElementById('customer_name');
    const customerPhoneField = document.getElementById('customer_phone');
    const customerAddressField = document.getElementById('customer_address');
    const customerEmailField = document.getElementById('customer_email');
    
    if (customerNameField) {
        const customerName = customerNameField.value.trim();
        if (!customerName) {
            errors.push('Le nom complet est requis.');
            isValid = false;
            customerNameField.classList.add('is-invalid');
        } else {
            customerNameField.classList.remove('is-invalid');
        }
    }
    
    if (customerPhoneField) {
        const customerPhone = customerPhoneField.value.trim();
        if (!customerPhone) {
            errors.push('Le numéro de téléphone est requis.');
            isValid = false;
            customerPhoneField.classList.add('is-invalid');
        } else {
            customerPhoneField.classList.remove('is-invalid');
        }
    }
    
    if (customerAddressField) {
        const customerAddress = customerAddressField.value.trim();
        if (!customerAddress) {
            errors.push('L\'adresse de livraison est requise.');
            isValid = false;
            customerAddressField.classList.add('is-invalid');
        } else {
            customerAddressField.classList.remove('is-invalid');
        }
    }
    
    // Vérifier l'email si l'utilisateur est connecté
    if (customerEmailField && customerEmailField.required) {
        const customerEmail = customerEmailField.value.trim();
        if (!customerEmail) {
            errors.push('L\'email est requis.');
            isValid = false;
            customerEmailField.classList.add('is-invalid');
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(customerEmail)) {
            errors.push('L\'email n\'est pas valide.');
            isValid = false;
            customerEmailField.classList.add('is-invalid');
        } else {
            customerEmailField.classList.remove('is-invalid');
        }
    }
    
    // Vérifier le mode de paiement
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentMethod) {
        errors.push('Veuillez sélectionner un mode de paiement.');
        isValid = false;
    }
    
    // Vérifier les conditions
    const termsCheckbox = document.getElementById('terms');
    if (!termsCheckbox.checked) {
        errors.push('Veuillez accepter les conditions générales de vente.');
        isValid = false;
        termsCheckbox.classList.add('is-invalid');
    } else {
        termsCheckbox.classList.remove('is-invalid');
    }
    
    // Afficher les erreurs ou soumettre
    if (!isValid) {
        // Afficher les erreurs dans la zone d'alerte
        const errorContainer = document.getElementById('checkout-errors');
        const errorList = document.getElementById('checkout-errors-list');
        
        if (errorContainer && errorList) {
            errorList.innerHTML = '';
            errors.forEach((error) => {
                const li = document.createElement('li');
                li.textContent = error;
                errorList.appendChild(li);
            });
            errorContainer.classList.remove('d-none');
            
            // Scroller vers la zone d'erreur
            errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            // Fallback sur alert si la zone n'existe pas
            let errorMessage = 'Veuillez corriger les erreurs suivantes :\n\n';
            errors.forEach((error, index) => {
                errorMessage += (index + 1) + '. ' + error + '\n';
            });
            alert(errorMessage);
        }
        
        // Réactiver le bouton
        document.getElementById('submit-btn').disabled = false;
        document.getElementById('submit-btn').innerHTML = '<i class="bi bi-check-circle"></i> Valider ma Commande';
        
        // Focus sur le premier champ en erreur
        const firstError = document.querySelector('.is-invalid');
        if (firstError) {
            setTimeout(() => {
                firstError.focus();
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 300);
        }
        
        return false;
    }
    
    // Cacher les erreurs si tout est valide
    const errorContainer = document.getElementById('checkout-errors');
    if (errorContainer) {
        errorContainer.classList.add('d-none');
    }
    
    // Tout est valide, soumettre le formulaire
    document.getElementById('submit-btn').disabled = true;
    document.getElementById('submit-btn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Traitement en cours...';
    
    // Soumettre le formulaire
    this.submit();
});

// Script de débogage pour vérifier l'interactivité des champs
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== DÉBOGAGE CHECKOUT ===');
    
    const nameField = document.getElementById('customer_name');
    const phoneField = document.getElementById('customer_phone');
    const addressField = document.getElementById('customer_address');
    const emailField = document.getElementById('customer_email');
    
    console.log('Champ nom:', nameField);
    console.log('Champ téléphone:', phoneField);
    console.log('Champ adresse:', addressField);
    console.log('Champ email:', emailField);
    
    if (nameField) {
        console.log('Nom - readonly:', nameField.readOnly);
        console.log('Nom - disabled:', nameField.disabled);
        console.log('Nom - pointer-events:', window.getComputedStyle(nameField).pointerEvents);
        console.log('Nom - z-index:', window.getComputedStyle(nameField).zIndex);
        
        // Test de focus
        nameField.addEventListener('click', function() {
            console.log('CLIC sur champ nom détecté!');
            this.focus();
        });
        
        nameField.addEventListener('focus', function() {
            console.log('FOCUS sur champ nom!');
        });
    }
    
    // Vérifier s'il y a des overlays qui bloquent
    const overlays = document.querySelectorAll('.spinner-overlay, .overlay, [style*="pointer-events: none"]');
    console.log('Overlays trouvés:', overlays.length);
    overlays.forEach(function(overlay, index) {
        console.log('Overlay', index, ':', overlay);
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>




