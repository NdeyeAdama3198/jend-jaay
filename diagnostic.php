<?php
/**
 * Diagnostic rapide du site
 */
require_once __DIR__ . '/config/config.php';

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Diagnostic</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; }";
echo ".section { background: #f0f0f0; padding: 15px; margin: 15px 0; border-radius: 5px; }";
echo ".success { color: green; }";
echo ".error { color: red; }";
echo ".warning { color: orange; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<h1>🔍 Diagnostic du Site</h1>";

echo "<div class='section'>";
echo "<h2>1. Base de Données</h2>";

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if ($pdo) {
        echo "<p class='success'>✓ Connexion OK</p>";
        
        // Vérifier les tables
        $tables = ['users', 'products', 'vendors', 'orders', 'carts'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "<p>✓ Table '$table': " . $count . " lignes</p>";
        }
    } else {
        echo "<p class='error'>✗ Erreur de connexion</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "</div>";

echo "<div class='section'>";
echo "<h2>2. Images</h2>";

$images_dir = __DIR__ . '/assets/images/products';
$images = array_diff(scandir($images_dir), ['.', '..', '.DS_Store']);

echo "<p>Images trouvées: " . count($images) . "</p>";
foreach ($images as $img) {
    $path = $images_dir . '/' . $img;
    $size = filesize($path);
    echo "<p>  • " . htmlspecialchars($img) . " (" . $size . " bytes)</p>";
}

echo "</div>";

echo "<div class='section'>";
echo "<h2>3. Configuration</h2>";
echo "<p>BASE_URL: " . BASE_URL . "</p>";
echo "<p>Répertoire images: " . htmlspecialchars($images_dir) . "</p>";

echo "</div>";

echo "<div class='section'>";
echo "<h2>Actions</h2>";
echo "<ul>";
echo "<li><a href='init_images.php'>→ Initialiser les images</a></li>";
echo "<li><a href='customer/products.php'>→ Voir les produits</a></li>";
echo "<li><a href='index.php'>→ Accueil</a></li>";
echo "</ul>";
echo "</div>";

echo "</body>";
echo "</html>";
?>
