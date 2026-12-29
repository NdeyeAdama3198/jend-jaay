<?php
/**
 * Script pour corriger les noms des images dans la base de données
 * pour correspondre aux fichiers réels dans le dossier products/
 */
require_once __DIR__ . '/config/config.php';

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Correction Images Produits</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; }";
echo ".section { background: #f0f0f0; padding: 15px; margin: 15px 0; border-radius: 5px; }";
echo ".success { color: green; }";
echo ".error { color: red; }";
echo ".warning { color: orange; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<h1>🔧 Correction des Images Produits</h1>";

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if ($pdo) {
        echo "<div class='section'>";
        echo "<h2>Connexion DB: OK</h2>";
        echo "</div>";
        
        // Mapping des produits existants vers les images réelles
        $imageMapping = [
            'Tomates Bio' => 'piment.jpg',
            'Carottes Bio' => 'carotte.jpg',
            'Pommes Golden' => 'mais.jpg',
            'Salades Vertes' => 'choux.jpg',
            'Baguette Tradition' => 'arachides.jpg',
            'Croissants' => 'haricot.jpg',
            'Pain Complet' => 'mais.jpg',
            'Tarte aux Pommes' => 'piment.jpg'
        ];
        
        echo "<div class='section'>";
        echo "<h2>Mise à jour des images</h2>";
        
        foreach ($imageMapping as $productName => $imageName) {
            $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE name = ?");
            $result = $stmt->execute([$imageName, $productName]);
            
            if ($result) {
                echo "<p class='success'>✓ $productName → $imageName</p>";
            } else {
                echo "<p class='error'>✗ $productName → $imageName (échec)</p>";
            }
        }
        
        echo "</div>";
        
        echo "<div class='section'>";
        echo "<h2>Vérification après mise à jour</h2>";
        
        $stmt = $pdo->query("SELECT id, name, image FROM products");
        $products = $stmt->fetchAll();
        
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Nom</th><th>Image (DB)</th><th>Fichier existe?</th></tr>";
        
        foreach ($products as $product) {
            $imagePath = __DIR__ . '/assets/images/products/' . $product['image'];
            $fileExists = file_exists($imagePath);
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($product['id']) . "</td>";
            echo "<td>" . htmlspecialchars($product['name']) . "</td>";
            echo "<td>" . htmlspecialchars($product['image']) . "</td>";
            echo "<td class='" . ($fileExists ? 'success' : 'error') . "'>" . ($fileExists ? '✓ OUI' : '✗ NON') . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        echo "</div>";
        
        echo "<div class='section'>";
        echo "<h2>Actions</h2>";
        echo "<ul>";
        echo "<li><a href='check_images.php'>→ Vérifier à nouveau</a></li>";
        echo "<li><a href='customer/products.php'>→ Voir les produits</a></li>";
        echo "<li><a href='index.php'>→ Accueil</a></li>";
        echo "</ul>";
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
