<?php
/**
 * Test d'encodage des catégories
 */
header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/config/config.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if ($pdo) {
        // Force UTF-8
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        
        $stmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<!DOCTYPE html>\n";
        echo "<html lang='fr'>\n";
        echo "<head>\n";
        echo "    <meta charset='UTF-8'>\n";
        echo "    <meta http-equiv='Content-Type' content='text/html; charset=UTF-8'>\n";
        echo "    <title>Test Encodage Catégories</title>\n";
        echo "    <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap' rel='stylesheet'>\n";
        echo "    <style>\n";
        echo "        body { font-family: 'Poppins', sans-serif; padding: 40px; background: #f5f5f5; }\n";
        echo "        h1 { color: #00853E; }\n";
        echo "        .category { \n";
        echo "            display: inline-block;\n";
        echo "            margin: 10px;\n";
        echo "            padding: 15px 35px;\n";
        echo "            background: white;\n";
        echo "            border: 3px solid #00853E;\n";
        echo "            border-radius: 30px;\n";
        echo "            font-size: 1.2rem;\n";
        echo "            font-weight: 700;\n";
        echo "            color: #00853E;\n";
        echo "            text-rendering: optimizeLegibility;\n";
        echo "            -webkit-font-smoothing: antialiased;\n";
        echo "        }\n";
        echo "    </style>\n";
        echo "</head>\n";
        echo "<body>\n";
        echo "    <h1>🇸🇳 Test Encodage Catégories - Jënd-Jaay</h1>\n";
        echo "    <p><strong>Nombre de catégories :</strong> " . count($categories) . "</p>\n";
        echo "    <div>\n";
        
        foreach ($categories as $category) {
            echo "        <span class='category'>" . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . "</span>\n";
        }
        
        echo "    </div>\n";
        echo "    <hr>\n";
        echo "    <h2>Détails techniques :</h2>\n";
        echo "    <ul>\n";
        foreach ($categories as $category) {
            echo "        <li>\n";
            echo "            <strong>Catégorie :</strong> " . htmlspecialchars($category) . "<br>\n";
            echo "            <strong>Encodage détecté :</strong> " . mb_detect_encoding($category, 'UTF-8, ISO-8859-1, ASCII') . "<br>\n";
            echo "            <strong>Longueur :</strong> " . mb_strlen($category) . " caractères<br>\n";
            echo "            <strong>Bytes :</strong> " . strlen($category) . " bytes\n";
            echo "        </li><br>\n";
        }
        echo "    </ul>\n";
        echo "</body>\n";
        echo "</html>\n";
    } else {
        echo "Erreur de connexion à la base de données";
    }
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}


