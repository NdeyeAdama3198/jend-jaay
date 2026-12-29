<?php
/**
 * Script pour initialiser les images et les produits
 */
require_once __DIR__ . '/config/config.php';

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Initialisation des Images</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }";
echo "h1, h2 { color: #333; }";
echo ".success { color: green; }";
echo ".error { color: red; }";
echo ".warning { color: orange; }";
echo "ul { margin: 10px 0; }";
echo "li { margin: 5px 0; }";
echo ".section { background: white; padding: 15px; margin: 15px 0; border-radius: 5px; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<h1>🖼️ Initialisation des Images des Produits</h1>";

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Impossible de se connecter à la base de données");
    }
    
    echo "<div class='section'>";
    echo "<h2>1️⃣ Vérification de la base de données</h2>";
    
    // Vérifier les tables
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $product_count = $stmt->fetchColumn();
    
    if ($product_count == 0) {
        echo "<p class='warning'>⚠️ Aucun produit trouvé. Vous devez d'abord importer la base de données.</p>";
        echo "<p><a href='#'>Cliquez ici pour importer la base de données</a></p>";
    } else {
        echo "<p class='success'>✓ " . $product_count . " produits trouvés en base de données</p>";
    }
    echo "</div>";
    
    echo "<div class='section'>";
    echo "<h2>2️⃣ Création des images manquantes</h2>";
    
    $images_dir = __DIR__ . '/assets/images/products';
    $missing_images = [
        'tomate.jpg' => [220, 50, 50],
        'pomme.jpg' => [100, 150, 50],
        'salade.jpg' => [50, 150, 80]
    ];
    
    $created = 0;
    $existing = 0;
    
    foreach ($missing_images as $image_name => $color_rgb) {
        $image_path = $images_dir . '/' . $image_name;
        
        if (file_exists($image_path)) {
            echo "<p class='success'>✓ " . htmlspecialchars($image_name) . " (existe déjà)</p>";
            $existing++;
            continue;
        }
        
        // Créer l'image
        $width = 400;
        $height = 300;
        $image = imagecreatetruecolor($width, $height);
        
        $color = imagecolorallocate($image, $color_rgb[0], $color_rgb[1], $color_rgb[2]);
        $white = imagecolorallocate($image, 255, 255, 255);
        $gray = imagecolorallocate($image, 200, 200, 200);
        
        imagefilledrectangle($image, 0, 0, $width, $height, $color);
        
        for ($i = 0; $i < 20; $i++) {
            $x = rand(0, $width);
            $y = rand(0, $height);
            $radius = rand(10, 50);
            imagefilledellipse($image, $x, $y, $radius, $radius, $gray);
        }
        
        $text = ucfirst(pathinfo($image_name, PATHINFO_FILENAME));
        $text_width = strlen($text) * 9;
        $x = max(5, ($width - $text_width) / 2);
        $y = max(5, ($height - 16) / 2);
        
        imagestring($image, 5, $x, $y, $text, $white);
        
        if (imagejpeg($image, $image_path, 85)) {
            chmod($image_path, 0644);
            echo "<p class='success'>✓ " . htmlspecialchars($image_name) . " (créée)</p>";
            $created++;
        } else {
            echo "<p class='error'>✗ " . htmlspecialchars($image_name) . " (erreur)</p>";
        }
        
        imagedestroy($image);
    }
    
    echo "<p>Résumé: " . $created . " créées, " . $existing . " existantes</p>";
    echo "</div>";
    
    echo "<div class='section'>";
    echo "<h2>3️⃣ Mise à jour des produits avec les images</h2>";
    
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
    
    $stmt = $pdo->query("SELECT id, name, image FROM products ORDER BY id");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $updated = 0;
    echo "<ul>";
    
    foreach ($products as $product) {
        $product_name = $product['name'];
        $current_image = $product['image'];
        $new_image = null;
        
        // Chercher l'image correspondante
        foreach ($products_images as $name => $image) {
            if (stripos($product_name, $name) !== false || stripos($name, $product_name) !== false) {
                $new_image = $image;
                break;
            }
        }
        
        // Mettre à jour si trouvé
        if ($new_image && $new_image !== $current_image) {
            $update_stmt = $pdo->prepare("UPDATE products SET image = :image WHERE id = :id");
            $update_stmt->execute([':image' => $new_image, ':id' => $product['id']]);
            echo "<li class='success'>✓ " . htmlspecialchars($product_name) . " → " . htmlspecialchars($new_image) . "</li>";
            $updated++;
        } elseif ($current_image) {
            echo "<li>○ " . htmlspecialchars($product_name) . " (image: " . htmlspecialchars($current_image) . ")</li>";
        } else {
            if ($new_image) {
                $update_stmt = $pdo->prepare("UPDATE products SET image = :image WHERE id = :id");
                $update_stmt->execute([':image' => $new_image, ':id' => $product['id']]);
                echo "<li class='success'>✓ " . htmlspecialchars($product_name) . " → " . htmlspecialchars($new_image) . "</li>";
                $updated++;
            } else {
                echo "<li class='warning'>? " . htmlspecialchars($product_name) . " (pas d'image)</li>";
            }
        }
    }
    
    echo "</ul>";
    echo "<p>Total mis à jour: " . $updated . "</p>";
    echo "</div>";
    
    echo "<div class='section'>";
    echo "<h2>✅ Initialisation terminée!</h2>";
    echo "<p><a href='" . BASE_URL . "customer/products.php'>Voir les produits →</a></p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='section'>";
    echo "<p class='error'>❌ Erreur: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
    error_log("Erreur init images: " . $e->getMessage());
}

echo "</body>";
echo "</html>";
?>
