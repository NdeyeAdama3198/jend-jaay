<?php
/**
 * Script pour corriger les images et l'espacement
 */

echo "🔧 CORRECTION DES IMAGES ET ESPACEMENT\n\n";

// 1. Vérifier MAMP
echo "1️⃣ Vérification MAMP...\n";
if (!file_exists('/Applications/MAMP/tmp/mysql/mysql.sock')) {
    echo "   ❌ MySQL n'est pas démarré !\n";
    echo "   👉 Démarrez MAMP d'abord !\n\n";
    exit(1);
}
echo "   ✅ MySQL est démarré\n\n";

// 2. Connexion base de données
echo "2️⃣ Connexion à la base de données...\n";
require_once __DIR__ . '/config/config.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion");
    }
    echo "   ✅ Connecté à la base\n\n";
    
    // 3. Mise à jour des images
    echo "3️⃣ Mise à jour des images dans la base...\n";
    
    $updates = [
        ['id' => 1, 'name' => 'Haricot', 'image' => 'haricot.jpg'],
        ['id' => 2, 'name' => 'Arachides', 'image' => 'arachides.jpg'],
        ['id' => 3, 'name' => 'Maïs frais', 'image' => 'mais.jpg'],
        ['id' => 4, 'name' => 'Choux verts', 'image' => 'choux.jpg'],
        ['id' => 5, 'name' => 'Carottes', 'image' => 'carotte.jpg'],
        ['id' => 6, 'name' => 'Piment rouge', 'image' => 'piment.jpg']
    ];
    
    foreach ($updates as $update) {
        $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
        $stmt->execute([$update['image'], $update['id']]);
        echo "   ✅ {$update['name']} → {$update['image']}\n";
    }
    
    echo "\n4️⃣ Vérification des images...\n";
    $stmt = $pdo->query("SELECT id, name, image FROM products LIMIT 6");
    $products = $stmt->fetchAll();
    
    foreach ($products as $product) {
        $imagePath = __DIR__ . '/assets/images/products/' . $product['image'];
        if (file_exists($imagePath)) {
            echo "   ✅ {$product['name']} : {$product['image']} (existe)\n";
        } else {
            echo "   ⚠️  {$product['name']} : {$product['image']} (manquante)\n";
        }
    }
    
    echo "\n✅ TERMINÉ !\n\n";
    echo "📋 ACTIONS À FAIRE :\n";
    echo "1. Fermer complètement votre navigateur\n";
    echo "2. Rouvrir le navigateur\n";
    echo "3. Aller sur : http://localhost:8888/marche%20local/\n";
    echo "4. Faire : Cmd + Shift + R (Mac) ou Ctrl + F5 (Windows)\n\n";
    
} catch (Exception $e) {
    echo "   ❌ Erreur : " . $e->getMessage() . "\n";
    exit(1);
}


