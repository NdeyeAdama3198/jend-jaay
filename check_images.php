<?php
/**
 * Script pour vérifier les images des produits
 */
require_once __DIR__ . '/config/config.php';

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Vérification Images Produits</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; }";
echo ".section { background: #f0f0f0; padding: 15px; margin: 15px 0; border-radius: 5px; }";
echo ".success { color: green; }";
echo ".error { color: red; }";
echo ".warning { color: orange; }";
echo "table { border-collapse: collapse; width: 100%; }";
echo "th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }";
echo "th { background-color: #4CAF50; color: white; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<h1>🔍 Vérification des Images Produits</h1>";

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if ($pdo) {
        echo "<div class='section'>";
        echo "<h2>Connexion DB: OK</h2>";
        echo "<p>Base de données: marche_local</p>";
        echo "</div>";
        
        echo "<div class='section'>";
        echo "<h2>Produits et leurs images</h2>";
        
        $stmt = $pdo->query("SELECT id, name, image FROM products");
        $products = $stmt->fetchAll();
        
        echo "<p>Nombre de produits: " . count($products) . "</p>";
        
        echo "<table>";
        echo "<tr><th>ID</th><th>Nom</th><th>Image (DB)</th><th>Fichier existe?</th><th>URL Test</th></tr>";
        
        foreach ($products as $product) {
            $imagePath = __DIR__ . '/assets/images/products/' . $product['image'];
            $fileExists = file_exists($imagePath);
            $imageUrl = BASE_URL . 'assets/images/products/' . $product['image'];
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($product['id']) . "</td>";
            echo "<td>" . htmlspecialchars($product['name']) . "</td>";
            echo "<td>" . htmlspecialchars($product['image'] ?? 'NULL') . "</td>";
            echo "<td class='" . ($fileExists ? 'success' : 'error') . "'>" . ($fileExists ? '✓ OUI' : '✗ NON') . "</td>";
            echo "<td><a href='" . htmlspecialchars($imageUrl) . "' target='_blank'>Voir</a></td>";
            echo "</tr>";
        }
        
        echo "</table>";
        echo "</div>";
        
        echo "<div class='section'>";
        echo "<h2>Fallback image (no-image.jpg)</h2>";
        $fallbackPath = __DIR__ . '/assets/images/no-image.jpg';
        $fallbackExists = file_exists($fallbackPath);
        echo "<p class='" . ($fallbackExists ? 'success' : 'error') . "'>" . ($fallbackExists ? '✓ no-image.jpg existe' : '✗ no-image.jpg MANQUANT') . "</p>";
        echo "</div>";
        
    } else {
        echo "<p class='error'>✗ Erreur de connexion DB</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "</body>";
echo "</html>";
?>
