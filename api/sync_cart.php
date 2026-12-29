<?php
/**
 * API pour synchroniser le panier avec la base de données
 */
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

// Vérifier la méthode
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        throw new Exception("Erreur de connexion à la base de données");
    }
    
    // Vérifier et créer la table cart si elle n'existe pas
    $stmt = $pdo->query("SHOW TABLES LIKE 'cart'");
    if (!$stmt->fetch()) {
        $createTableSQL = "
            CREATE TABLE IF NOT EXISTS cart (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                session_id VARCHAR(255) NULL,
                product_id INT NOT NULL,
                quantity INT NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
                INDEX idx_user_id (user_id),
                INDEX idx_session_id (session_id),
                INDEX idx_product_id (product_id),
                INDEX idx_user_product (user_id, product_id),
                INDEX idx_session_product (session_id, product_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        $pdo->exec($createTableSQL);
    }
    
    // Récupérer les données
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['items']) || !is_array($input['items'])) {
        throw new Exception("Données invalides");
    }
    
    // Obtenir user_id ou session_id
    $user_id = null;
    $session_id = null;
    
    if (isLoggedIn()) {
        $user_id = $_SESSION['user_id'];
        // Supprimer les anciens paniers de cet utilisateur
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
    } else {
        // Utiliser session_id pour les invités
        if (!isset($_SESSION['guest_session_id'])) {
            $_SESSION['guest_session_id'] = session_id() . '_' . time();
        }
        $session_id = $_SESSION['guest_session_id'];
        // Supprimer les anciens paniers de cette session
        $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
        $stmt->execute([$session_id]);
    }
    
    // Insérer les nouveaux items
    $inserted = 0;
    foreach ($input['items'] as $item) {
        if (!isset($item['product_id']) || !isset($item['quantity'])) {
            continue;
        }
        
        // Vérifier si l'item existe déjà
        if ($user_id) {
            $checkStmt = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
            $checkStmt->execute([$user_id, $item['product_id']]);
        } else {
            $checkStmt = $pdo->prepare("SELECT id FROM cart WHERE session_id = ? AND product_id = ?");
            $checkStmt->execute([$session_id, $item['product_id']]);
        }
        
        $existing = $checkStmt->fetch();
        
        if ($existing) {
            // Mettre à jour la quantité
            $updateStmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $updateStmt->execute([$item['quantity'], $existing['id']]);
        } else {
            // Insérer un nouvel item
            $stmt = $pdo->prepare("
                INSERT INTO cart (user_id, session_id, product_id, quantity) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $user_id,
                $session_id,
                $item['product_id'],
                $item['quantity']
            ]);
        }
        $inserted++;
    }
    
    echo json_encode([
        'success' => true,
        'message' => "$inserted article(s) synchronisé(s)",
        'inserted' => $inserted
    ]);
    
} catch (Exception $e) {
    error_log("Erreur sync_cart: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la synchronisation: ' . $e->getMessage()
    ]);
}
