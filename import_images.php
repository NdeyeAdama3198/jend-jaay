<?php
/**
 * Script d'importation automatique des images de produits
 * Copie les images depuis Bureau/agricole et les associe aux produits
 */

require_once __DIR__ . '/config/config.php';

// Désactiver le cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$db = new Database();
$pdo = $db->connect();

// Chemins
$source_dir = $_SERVER['HOME'] . '/Desktop/agricole';
$target_dir = __DIR__ . '/assets/images/products';

// Résultats
$results = [
    'copied' => [],
    'renamed' => [],
    'updated' => [],
    'errors' => [],
    'skipped' => []
];

// Mapping des noms de fichiers vers les noms de produits
$product_mappings = [
    'mil' => ['Mil', 'mil'],
    'arachides' => ['Arachide', 'Arachides'],
    'mais' => ['Maïs', 'Mais'],
    'choux' => ['Choux', 'chou'],
    'carotte' => ['Carotte', 'carottes'],
    'piment' => ['Piment', 'piments'],
    'haricot' => ['Haricot', 'haricots'],
    'tomate' => ['Tomate', 'tomates'],
    'oignon' => ['Oignon', 'oignons'],
    'mangue' => ['Mangue', 'mangues'],
    'pasteque' => ['Pastèque', 'pasteques'],
];

// Extensions autorisées
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Fonction pour normaliser le nom de fichier
function normalizeFilename($filename) {
    // Retirer l'extension
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Convertir en minuscules
    $name = mb_strtolower($name);
    
    // Retirer les accents
    $name = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name);
    
    // Retirer les espaces et caractères spéciaux
    $name = preg_replace('/[^a-z0-9_-]/', '', $name);
    
    return $name . '.' . $ext;
}

// Fonction pour copier et traiter une image
function processImage($source_file, $target_dir, &$results) {
    global $allowed_extensions;
    
    $filename = basename($source_file);
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Vérifier l'extension
    if (!in_array($ext, $allowed_extensions)) {
        $results['skipped'][] = "$filename (extension non supportée)";
        return null;
    }
    
    // Normaliser le nom
    $normalized_name = normalizeFilename($filename);
    $target_file = $target_dir . '/' . $normalized_name;
    
    // Copier le fichier
    if (copy($source_file, $target_file)) {
        // Ajuster les permissions
        chmod($target_file, 0644);
        
        $results['copied'][] = $filename;
        
        if ($filename !== $normalized_name) {
            $results['renamed'][] = "$filename → $normalized_name";
        }
        
        return $normalized_name;
    } else {
        $results['errors'][] = "Erreur lors de la copie de $filename";
        return null;
    }
}

// Fonction pour mettre à jour la base de données
function updateProductImage($pdo, $product_name_pattern, $image_filename, &$results) {
    try {
        $stmt = $pdo->prepare("
            UPDATE products 
            SET image = :image 
            WHERE name LIKE :pattern
        ");
        
        $pattern = '%' . $product_name_pattern . '%';
        $stmt->execute([
            'image' => $image_filename,
            'pattern' => $pattern
        ]);
        
        if ($stmt->rowCount() > 0) {
            $results['updated'][] = "$product_name_pattern → $image_filename";
            return true;
        }
        
        return false;
    } catch (PDOException $e) {
        $results['errors'][] = "Erreur DB pour $product_name_pattern: " . $e->getMessage();
        return false;
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Images - Jënd-Jaay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00853E 0%, #FFCD00 50%, #CE1126 100%);
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .container {
            max-width: 900px;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
        .card-header {
            background: linear-gradient(135deg, #00853E, #006B32);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            padding: 25px;
        }
        .badge {
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 0.9rem;
        }
        .list-group-item {
            border-left: none;
            border-right: none;
            padding: 12px 20px;
        }
        .list-group-item:first-child {
            border-top: none;
        }
        .list-group-item:last-child {
            border-bottom: none;
        }
        .icon-lg {
            font-size: 3rem;
        }
        .btn-custom {
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .progress {
            height: 30px;
            border-radius: 15px;
        }
        .section-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <i class="bi bi-images icon-lg d-block mb-3"></i>
                <h2 class="mb-0">🇸🇳 Importation des Images de Produits</h2>
                <p class="mb-0 mt-2 opacity-75">Jënd-Jaay - Automatisation Complète</p>
            </div>
            <div class="card-body p-4">
                
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import'])): ?>
    
    <?php
    // ÉTAPE 1 : Vérifier que le dossier source existe
    if (!is_dir($source_dir)) {
        $results['errors'][] = "Le dossier '$source_dir' n'existe pas !";
    } else {
        // ÉTAPE 2 : Scanner le dossier source
        $files = scandir($source_dir);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            
            $source_file = $source_dir . '/' . $file;
            
            if (is_file($source_file)) {
                // Copier et normaliser l'image
                $normalized_name = processImage($source_file, $target_dir, $results);
                
                if ($normalized_name) {
                    // ÉTAPE 3 : Associer à un produit dans la base de données
                    $base_name = pathinfo($normalized_name, PATHINFO_FILENAME);
                    
                    // Chercher la correspondance
                    $updated = false;
                    foreach ($product_mappings as $key => $patterns) {
                        if (strpos($base_name, $key) !== false) {
                            foreach ($patterns as $pattern) {
                                if (updateProductImage($pdo, $pattern, $normalized_name, $results)) {
                                    $updated = true;
                                    break 2;
                                }
                            }
                        }
                    }
                    
                    // Si pas de correspondance, essayer avec le nom du fichier
                    if (!$updated) {
                        updateProductImage($pdo, $base_name, $normalized_name, $results);
                    }
                }
            }
        }
    }
    ?>
    
    <!-- Résultats -->
    <div class="text-center mb-4">
        <i class="bi bi-check-circle-fill text-success icon-lg"></i>
        <h3 class="mt-3">Import Terminé !</h3>
    </div>
    
    <!-- Statistiques -->
    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="p-3 bg-success bg-opacity-10 rounded">
                <div class="fs-2 fw-bold text-success"><?php echo count($results['copied']); ?></div>
                <small class="text-muted">Images Copiées</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-info bg-opacity-10 rounded">
                <div class="fs-2 fw-bold text-info"><?php echo count($results['renamed']); ?></div>
                <small class="text-muted">Renommées</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-primary bg-opacity-10 rounded">
                <div class="fs-2 fw-bold text-primary"><?php echo count($results['updated']); ?></div>
                <small class="text-muted">BD Mises à Jour</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-warning bg-opacity-10 rounded">
                <div class="fs-2 fw-bold text-warning"><?php echo count($results['errors']); ?></div>
                <small class="text-muted">Erreurs</small>
            </div>
        </div>
    </div>
    
    <hr class="my-4">
    
    <!-- Détails des opérations -->
    <?php if (!empty($results['copied'])): ?>
    <div class="mb-4">
        <div class="section-title">
            <i class="bi bi-check-circle-fill text-success"></i>
            Images Copiées (<?php echo count($results['copied']); ?>)
        </div>
        <ul class="list-group">
            <?php foreach ($results['copied'] as $file): ?>
            <li class="list-group-item">
                <i class="bi bi-file-image text-success"></i> <?php echo htmlspecialchars($file); ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($results['renamed'])): ?>
    <div class="mb-4">
        <div class="section-title">
            <i class="bi bi-pencil-square text-info"></i>
            Fichiers Renommés (<?php echo count($results['renamed']); ?>)
        </div>
        <ul class="list-group">
            <?php foreach ($results['renamed'] as $rename): ?>
            <li class="list-group-item">
                <i class="bi bi-arrow-right text-info"></i> <?php echo htmlspecialchars($rename); ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($results['updated'])): ?>
    <div class="mb-4">
        <div class="section-title">
            <i class="bi bi-database-fill-check text-primary"></i>
            Produits Mis à Jour (<?php echo count($results['updated']); ?>)
        </div>
        <ul class="list-group">
            <?php foreach ($results['updated'] as $update): ?>
            <li class="list-group-item">
                <i class="bi bi-link-45deg text-primary"></i> <?php echo htmlspecialchars($update); ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($results['skipped'])): ?>
    <div class="mb-4">
        <div class="section-title">
            <i class="bi bi-skip-forward-fill text-secondary"></i>
            Fichiers Ignorés (<?php echo count($results['skipped']); ?>)
        </div>
        <ul class="list-group">
            <?php foreach ($results['skipped'] as $skipped): ?>
            <li class="list-group-item text-muted">
                <i class="bi bi-x-circle"></i> <?php echo htmlspecialchars($skipped); ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($results['errors'])): ?>
    <div class="mb-4">
        <div class="section-title">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i>
            Erreurs (<?php echo count($results['errors']); ?>)
        </div>
        <ul class="list-group">
            <?php foreach ($results['errors'] as $error): ?>
            <li class="list-group-item text-danger">
                <i class="bi bi-x-circle-fill"></i> <?php echo htmlspecialchars($error); ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <!-- Actions -->
    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-success btn-custom">
            <i class="bi bi-house-fill"></i> Voir le Site
        </a>
        <a href="import_images.php" class="btn btn-outline-secondary btn-custom">
            <i class="bi bi-arrow-clockwise"></i> Réimporter
        </a>
    </div>
    
<?php else: ?>
    
    <!-- Formulaire d'import -->
    <div class="alert alert-info">
        <i class="bi bi-info-circle-fill"></i>
        <strong>Ce script va :</strong>
        <ul class="mb-0 mt-2">
            <li>Copier toutes les images depuis <code>~/Desktop/agricole</code></li>
            <li>Les renommer en minuscules sans accents</li>
            <li>Les placer dans <code>/assets/images/products/</code></li>
            <li>Les associer automatiquement aux produits dans la base de données</li>
        </ul>
    </div>
    
    <!-- Vérification du dossier source -->
    <div class="card bg-light mb-4">
        <div class="card-body">
            <h5 class="card-title">
                <i class="bi bi-folder2-open"></i> Dossier Source
            </h5>
            <p class="mb-2"><code><?php echo htmlspecialchars($source_dir); ?></code></p>
            <?php if (is_dir($source_dir)): ?>
                <?php 
                $files = array_diff(scandir($source_dir), ['.', '..']);
                $image_files = array_filter($files, function($file) use ($source_dir, $allowed_extensions) {
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    return is_file($source_dir . '/' . $file) && in_array($ext, $allowed_extensions);
                });
                ?>
                <span class="badge bg-success">
                    <i class="bi bi-check-circle-fill"></i> Trouvé - <?php echo count($image_files); ?> image(s) détectée(s)
                </span>
                
                <?php if (!empty($image_files)): ?>
                <div class="mt-3">
                    <strong>Images détectées :</strong>
                    <ul class="mt-2">
                        <?php foreach (array_slice($image_files, 0, 10) as $file): ?>
                        <li><small><?php echo htmlspecialchars($file); ?></small></li>
                        <?php endforeach; ?>
                        <?php if (count($image_files) > 10): ?>
                        <li><small class="text-muted">... et <?php echo count($image_files) - 10; ?> autre(s)</small></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <span class="badge bg-danger">
                    <i class="bi bi-x-circle-fill"></i> Dossier non trouvé
                </span>
                <div class="alert alert-warning mt-3 mb-0">
                    <strong>Action requise :</strong> Créez un dossier nommé <strong>agricole</strong> sur votre Bureau et placez-y vos images.
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Vérification du dossier cible -->
    <div class="card bg-light mb-4">
        <div class="card-body">
            <h5 class="card-title">
                <i class="bi bi-folder-check"></i> Dossier Cible
            </h5>
            <p class="mb-2"><code><?php echo htmlspecialchars($target_dir); ?></code></p>
            <?php if (is_dir($target_dir) && is_writable($target_dir)): ?>
                <span class="badge bg-success">
                    <i class="bi bi-check-circle-fill"></i> Accessible en écriture
                </span>
            <?php else: ?>
                <span class="badge bg-danger">
                    <i class="bi bi-x-circle-fill"></i> Problème d'accès
                </span>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Bouton d'import -->
    <form method="POST" class="text-center">
        <button type="submit" name="import" class="btn btn-success btn-lg btn-custom" 
                <?php echo (!is_dir($source_dir) || empty($image_files)) ? 'disabled' : ''; ?>>
            <i class="bi bi-cloud-upload-fill"></i> Lancer l'Import
        </button>
    </form>
    
<?php endif; ?>
                
            </div>
        </div>
        
        <div class="text-center mt-4 text-white">
            <small>
                <i class="bi bi-shield-check"></i> Script sécurisé | 
                <i class="bi bi-clock"></i> Janvier 2026 | 
                <i class="bi bi-flag"></i> Jënd-Jaay 🇸🇳
            </small>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
