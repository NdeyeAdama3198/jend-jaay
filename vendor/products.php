<?php
/**
 * Gestion des produits - Vendeur
 */
require_once __DIR__ . '/../config/config.php';

requireLogin('vendor');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion à la base de données");
    }
    
    $vendorModel = new Vendor($pdo);
    $productModel = new Product($pdo);
    
    $vendor = $vendorModel->getByUserId($_SESSION['user_id']);
    
    if (!$vendor || $vendor['status'] !== 'approved') {
        redirect(BASE_URL . 'vendor/dashboard.php');
    }
    
    $action = $_GET['action'] ?? 'list';
    $product_id = $_GET['id'] ?? null;
    
    // === Traitement Ajout/Modification ===
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'edit'])) {
        $name = cleanInput($_POST['name'] ?? '');
        $description = cleanInput($_POST['description'] ?? '');
        $price = cleanInput($_POST['price'] ?? '');
        $stock = cleanInput($_POST['stock'] ?? '');
        $category = cleanInput($_POST['category'] ?? '');
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (!verifyCSRFToken($csrf_token)) {
            $_SESSION['error'] = "Token de sécurité invalide.";
        } elseif (empty($name) || empty($price) || empty($stock) || empty($category)) {
            $_SESSION['error'] = "Tous les champs obligatoires doivent être remplis.";
        } elseif (!is_numeric($price) || $price <= 0) {
            $_SESSION['error'] = "Le prix doit être un nombre positif.";
        } elseif (!is_numeric($stock) || $stock < 0) {
            $_SESSION['error'] = "Le stock doit être un nombre positif ou zéro.";
        } else {
            $product_data = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'category' => $category
            ];
            
            // Gestion de l'upload d'image
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image_filename = uploadImage($_FILES['image'], 'products');
                if ($image_filename) {
                    $product_data['image'] = $image_filename;
                } else {
                    $_SESSION['warning'] = "L'image n'a pas pu être uploadée.";
                }
            }
            
            if ($action === 'add') {
                $result = $productModel->create($vendor['id'], $product_data);
                if ($result) {
                    $_SESSION['success'] = "Produit ajouté avec succès !";
                    redirect(BASE_URL . 'vendor/products.php');
                } else {
                    $_SESSION['error'] = "Erreur lors de l'ajout du produit.";
                }
            } else { // edit
                if (!$product_data['image']) {
                    unset($product_data['image']);
                }
                $result = $productModel->update($product_id, $product_data);
                if ($result) {
                    $_SESSION['success'] = "Produit modifié avec succès !";
                    redirect(BASE_URL . 'vendor/products.php');
                } else {
                    $_SESSION['error'] = "Erreur lors de la modification du produit.";
                }
            }
        }
    }
    
    // === Traitement Suppression ===
    if ($action === 'delete' && $product_id) {
        $product = $productModel->getById($product_id);
        if ($product && $product['vendor_id'] == $vendor['id']) {
            if ($productModel->delete($product_id)) {
                $_SESSION['success'] = "Produit supprimé avec succès !";
            } else {
                $_SESSION['error'] = "Erreur lors de la suppression du produit.";
            }
        }
        redirect(BASE_URL . 'vendor/products.php');
    }
    
    // === Récupération des données ===
    $products = $productModel->getByVendor($vendor['id']);
    
    // Pour l'édition
    $edit_product = null;
    if ($action === 'edit' && $product_id) {
        $edit_product = $productModel->getById($product_id);
        if (!$edit_product || $edit_product['vendor_id'] != $vendor['id']) {
            $_SESSION['error'] = "Produit introuvable.";
            redirect(BASE_URL . 'vendor/products.php');
        }
    }
    
} catch (Exception $e) {
    error_log("Erreur vendor products: " . $e->getMessage());
    $_SESSION['error'] = "Une erreur est survenue.";
    redirect(BASE_URL . 'vendor/dashboard.php');
}

$page_title = ($action === 'add') ? "Ajouter un Produit" : (($action === 'edit') ? "Modifier un Produit" : "Mes Produits");
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4 mb-5">
    <?php if ($action === 'add' || $action === 'edit'): ?>
        <!-- Formulaire Ajout/Modification -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-<?php echo $action === 'add' ? 'plus-circle' : 'pencil-square'; ?>"></i>
                            <?php echo $action === 'add' ? 'Ajouter un Produit' : 'Modifier le Produit'; ?>
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php echo displayFlashMessage(); ?>
                        
                        <form method="POST" enctype="multipart/form-data" id="productForm">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="bi bi-tag"></i> Nom du Produit *
                                </label>
                                <input type="text" class="form-control" id="name" name="name" required
                                       value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>"
                                       placeholder="Ex: Tomates Bio" autocomplete="off">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="bi bi-file-text"></i> Description
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="4"
                                          placeholder="Décrivez votre produit..." autocomplete="off"><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="price" class="form-label">
                                        <i class="bi bi-currency-euro"></i> Prix (FCFA) *
                                    </label>
                                    <input type="number" step="0.01" class="form-control" id="price" name="price" required
                                           value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>"
                                           placeholder="1000" autocomplete="off">
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="stock" class="form-label">
                                        <i class="bi bi-box-seam"></i> Stock *
                                    </label>
                                    <input type="number" class="form-control" id="stock" name="stock" required
                                           value="<?php echo $edit_product ? $edit_product['stock'] : ''; ?>"
                                           placeholder="100" autocomplete="off">
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="category" class="form-label">
                                        <i class="bi bi-grid"></i> Catégorie *
                                    </label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">Choisir...</option>
                                        <?php 
                                        $categories = ['Fruits', 'Légumes', 'Pain', 'Viennoiseries', 'Pâtisseries', 'Épicerie', 'Céréales', 'Poissons', 'Viandes', 'Produits Locaux', 'Boissons', 'Condiments'];
                                        foreach ($categories as $cat):
                                            $selected = ($edit_product && $edit_product['category'] === $cat) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $cat; ?>" <?php echo $selected; ?>><?php echo $cat; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">
                                    <i class="bi bi-image"></i> Image du Produit
                                    <?php if ($edit_product && $edit_product['image']): ?>
                                        <span class="text-muted">(Laisser vide pour conserver l'image actuelle)</span>
                                    <?php endif; ?>
                                </label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*"
                                       onchange="previewImage(this, 'imagePreview')" style="pointer-events: auto !important; cursor: pointer !important;">
                                <small class="form-text text-muted">Formats acceptés: JPG, PNG, GIF. Max: 5MB</small>
                                
                                <div id="imagePreview" class="image-preview mt-3">
                                    <?php if ($edit_product && $edit_product['image']): ?>
                                        <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo htmlspecialchars($edit_product['image']); ?>" 
                                             alt="Image actuelle" class="img-fluid">
                                    <?php else: ?>
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> <?php echo $action === 'add' ? 'Ajouter' : 'Modifier'; ?>
                                </button>
                                <a href="products.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <style>
        /* FORCER l'interactivité de TOUS les champs de formulaire */
        #productForm,
        #productForm *,
        #productForm input,
        #productForm textarea,
        #productForm select,
        #productForm button {
            pointer-events: auto !important;
            user-select: text !important;
            -webkit-user-select: text !important;
            -moz-user-select: text !important;
            -ms-user-select: text !important;
        }

        .form-control,
        .form-control:focus,
        .form-control:active,
        .form-select,
        .form-select:focus,
        input[type="text"],
        input[type="number"],
        input[type="text"]:focus,
        input[type="number"]:focus,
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
        .card label,
        .card a {
            pointer-events: auto !important;
        }
        </style>
        
        <script>
        // Script pour forcer l'interactivité des champs
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const formFields = document.querySelectorAll('#productForm input, #productForm textarea, #productForm select');
                formFields.forEach(function(field) {
                    // Forcer les propriétés d'interactivité
                    field.style.pointerEvents = 'auto';
                    if (field.type !== 'file') {
                        field.style.userSelect = 'text';
                        field.style.cursor = 'text';
                    } else {
                        field.style.cursor = 'pointer';
                    }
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
                    if (card.querySelector('#productForm')) {
                        card.style.pointerEvents = 'none';
                    }
                });
                
                // Réactiver pointer-events sur les éléments interactifs
                const interactiveElements = document.querySelectorAll('.card input, .card textarea, .card select, .card button, .card label, .card a');
                interactiveElements.forEach(function(el) {
                    el.style.pointerEvents = 'auto';
                });
                
                console.log('Champs de formulaire produit activés:', formFields.length);
            }, 100);
        });
        </script>
    
    <?php else: ?>
        <!-- Liste des produits -->
        <div class="row mb-4">
            <div class="col">
                <h1 class="display-6">
                    <i class="bi bi-box-seam"></i> Mes Produits
                </h1>
                <p class="text-muted">Gérez votre catalogue de produits</p>
            </div>
            <div class="col-auto">
                <a href="products.php?action=add" class="btn btn-success btn-lg">
                    <i class="bi bi-plus-circle"></i> Ajouter un Produit
                </a>
            </div>
        </div>
        
        <?php echo displayFlashMessage(); ?>
        
        <?php if (!empty($products)): ?>
            <div class="row">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 product-card">
                            <?php if ($product['stock'] == 0): ?>
                                <span class="badge bg-danger">Rupture</span>
                            <?php elseif ($product['stock'] < 10): ?>
                                <span class="badge bg-warning">Stock faible</span>
                            <?php endif; ?>
                            
                            <?php if ($product['image']): ?>
                                <img src="<?php echo BASE_URL; ?>assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     onerror="this.src='<?php echo BASE_URL; ?>assets/images/no-image.jpg'">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <span class="badge bg-success mb-2"><?php echo htmlspecialchars($product['category']); ?></span>
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                    <span class="product-stock">
                                        <i class="bi bi-box-seam"></i> <?php echo $product['stock']; ?>
                                    </span>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="products.php?action=edit&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary flex-fill">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>
                                    <a href="products.php?action=delete&id=<?php echo $product['id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirmDelete('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle fs-1"></i>
                <h4 class="mt-3">Aucun produit pour le moment</h4>
                <p>Commencez par ajouter votre premier produit !</p>
                <a href="products.php?action=add" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Ajouter un Produit
                </a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>




