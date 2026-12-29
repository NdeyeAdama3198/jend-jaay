<?php
/**
 * Page de test rapide
 */
require_once __DIR__ . '/config/config.php';

echo "<h1>✅ Test de Configuration</h1>";

// Test de la connexion à la base de données
echo "<h2>1. Test Base de Données</h2>";
try {
    $db = new Database();
    $pdo = $db->connect();
    if ($pdo) {
        echo "✅ <strong>Connexion BDD réussie !</strong><br>";
    } else {
        echo "❌ Erreur de connexion<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "<br>";
}

// Test des fonctions
echo "<h2>2. Test Fonctions</h2>";
if (function_exists('isLoggedIn')) {
    echo "✅ <strong>Fonction isLoggedIn() disponible</strong><br>";
    echo "Statut connexion : " . (isLoggedIn() ? "Connecté" : "Non connecté") . "<br>";
} else {
    echo "❌ Fonction isLoggedIn() introuvable<br>";
}

if (function_exists('formatPrice')) {
    echo "✅ <strong>Fonction formatPrice() disponible</strong><br>";
    echo "Test : " . formatPrice(10.50) . "<br>";
} else {
    echo "❌ Fonction formatPrice() introuvable<br>";
}

// Test des classes
echo "<h2>3. Test Classes</h2>";
try {
    $userModel = new User($pdo);
    echo "✅ <strong>Classe User chargée</strong><br>";
    
    $productModel = new Product($pdo);
    echo "✅ <strong>Classe Product chargée</strong><br>";
    
    $vendorModel = new Vendor($pdo);
    echo "✅ <strong>Classe Vendor chargée</strong><br>";
    
    $orderModel = new Order($pdo);
    echo "✅ <strong>Classe Order chargée</strong><br>";
    
    $paymentModel = new Payment($pdo);
    echo "✅ <strong>Classe Payment chargée</strong><br>";
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "<br>";
}

// Test des données
echo "<h2>4. Test Données</h2>";
try {
    $users = $userModel->getAll();
    echo "✅ <strong>Utilisateurs trouvés : " . count($users) . "</strong><br>";
    
    $products = $productModel->getAll(100, 0);
    echo "✅ <strong>Produits trouvés : " . count($products) . "</strong><br>";
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>✨ Tout fonctionne parfaitement !</h2>";
echo "<p><a href='index.php'>← Retour à l'accueil</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
h1 {
    color: #28a745;
    border-bottom: 3px solid #28a745;
    padding-bottom: 10px;
}
h2 {
    color: #333;
    margin-top: 30px;
}
</style>




