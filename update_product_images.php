<?php
/**
 * Script pour mettre à jour les images des produits
 */
require_once __DIR__ . '/config/config.php';

// Mapping des produits avec leurs images
$products_images = [
    'Tomates Bio' => 'tomate.jpg',
    'Tomate Bio' => 'tomate.jpg',
    'Carottes Bio' => 'carotte.jpg',
    'Carotte' => 'carotte.jpg',
    'Carotte Bio' => 'carotte.jpg',
    'Pommes Golden' => 'pomme.jpg',
    'Pomme Golden' => 'pomme.jpg',
    'Salades Vertes' => 'salade.jpg',
    'Salade Verte' => 'salade.jpg',
    'Arachides' => 'arachides.jpg',
    'Arachide' => 'arachides.jpg',
    'Maïs' => 'mais.jpg',
    'Choux' => 'choux.jpg',
    'Chou' => 'choux.jpg',
    'Piment' => 'piment.jpg',
    'Haricot' => 'haricot.jpg',
    'Haricots' => 'haricot.jpg'
];

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    
    echo "<h2>Mise à jour des images des produits</h2>";
    
    // Vérifier les produits actuels
    $stmt = $pdo->query("SELECT id, name, image FROM products ORDER BY id");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>Total de produits: " . count($products) . "</p>";
    echo "<ul>";
    
    $updated = 0;
    foreach ($products as $product) {
        $product_name = $product['name'];
        $current_image = $product['image'];
        
        // Chercher l'image correspondante
        $new_image = null;
        foreach ($products_images as $name => $image) {
            if (stripos($product_name, $name) !== false || stripos($name, $product_name) !== false) {
                $new_image = $image;
                break;
            }
        }
        
        // Si pas trouvé, chercher par correspondance partielle
        if (!$new_image) {
            foreach ($products_images as $name => $image) {
                if (levenshtein(strtolower($product_name), strtolower($name)) < 5) {
                    $new_image = $image;
                    break;
                }
            }
        }
        
        // Mettre à jour si trouvé
        if ($new_image && $new_image !== $current_image) {
            $update_stmt = $pdo->prepare("UPDATE products SET image = :image WHERE id = :id");
            $update_stmt->execute([':image' => $new_image, ':id' => $product['id']]);
            echo "<li>✓ Produit {$product['id']}: {$product_name} → {$new_image}</li>";
            $updated++;
        } elseif ($current_image) {
            echo "<li>○ Produit {$product['id']}: {$product_name} (image déjà: {$current_image})</li>";
        } else {
            if ($new_image) {
                $update_stmt = $pdo->prepare("UPDATE products SET image = :image WHERE id = :id");
                $update_stmt->execute([':image' => $new_image, ':id' => $product['id']]);
                echo "<li>✓ Produit {$product['id']}: {$product_name} → {$new_image}</li>";
                $updated++;
            } else {
                echo "<li>✗ Produit {$product['id']}: {$product_name} (pas d'image correspondante)</li>";
            }
        }
    }
    
    echo "</ul>";
    echo "<p><strong>{$updated} produits mis à jour</strong></p>";
    
    // Vérifier le répertoire des images
    $images_dir = __DIR__ . '/assets/images/products';
    $images = array_diff(scandir($images_dir), ['.', '..', '.DS_Store']);
    
    echo "<h3>Images disponibles dans le répertoire:</h3>";
    echo "<ul>";
    foreach ($images as $image) {
        echo "<li>" . htmlspecialchars($image) . "</li>";
    }
    echo "</ul>";
    
    // Afficher le URL de base
    echo "<h3>Configuration:</h3>";
    echo "<p>BASE_URL: " . BASE_URL . "</p>";
    echo "<p>Chemin des images: " . htmlspecialchars($images_dir) . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . htmlspecialchars($e->getMessage()) . "</p>";
    error_log("Erreur update images: " . $e->getMessage());
}
?>
