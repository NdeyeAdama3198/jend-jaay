<?php
/**
 * Script pour vérifier et créer les comptes de test
 */

echo "🔍 VÉRIFICATION DES COMPTES DE TEST\n\n";

// Connexion base de données
require_once __DIR__ . '/config/config.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    
    if (!$pdo) {
        echo "❌ Erreur de connexion à la base de données !\n";
        echo "👉 Démarrez MAMP d'abord !\n\n";
        exit(1);
    }
    
    echo "✅ Connecté à la base de données\n\n";
    
    // Comptes à vérifier/créer
    $comptes = [
        [
            'email' => 'admin@marche.local',
            'password' => 'Admin123!',
            'role' => 'admin',
            'nom' => 'Administrateur',
            'prenom' => 'Admin',
            'telephone' => '221771234567'
        ],
        [
            'email' => 'vendeur1@marche.local',
            'password' => 'Password123!',
            'role' => 'vendor',
            'nom' => 'Diallo',
            'prenom' => 'Mamadou',
            'telephone' => '221779876543',
            'company_name' => 'Ferme Bio Dakar',
            'status' => 'approved'
        ],
        [
            'email' => 'client1@marche.local',
            'password' => 'Password123!',
            'role' => 'customer',
            'nom' => 'Ndiaye',
            'prenom' => 'Fatou',
            'telephone' => '221765432109'
        ]
    ];
    
    echo "📋 Vérification des comptes...\n\n";
    
    foreach ($comptes as $compte) {
        // Vérifier si le compte existe
        $stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE email = ?");
        $stmt->execute([$compte['email']]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Le compte existe - mettre à jour le mot de passe
            $hashedPassword = password_hash($compte['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->execute([$hashedPassword, $compte['email']]);
            
            echo "✅ {$compte['role']} : {$compte['email']}\n";
            echo "   → Mot de passe mis à jour : {$compte['password']}\n";
            
            // Si vendeur, vérifier le statut
            if ($compte['role'] === 'vendor') {
                $stmt = $pdo->prepare("UPDATE users SET status = 'approved' WHERE email = ?");
                $stmt->execute([$compte['email']]);
                echo "   → Statut : Approuvé ✅\n";
            }
        } else {
            // Le compte n'existe pas - le créer
            $hashedPassword = password_hash($compte['password'], PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (email, password, first_name, last_name, phone, role";
            $values = "?, ?, ?, ?, ?, ?";
            $params = [
                $compte['email'],
                $hashedPassword,
                $compte['prenom'],
                $compte['nom'],
                $compte['telephone'],
                $compte['role']
            ];
            
            if ($compte['role'] === 'vendor') {
                $sql .= ", company_name, status";
                $values .= ", ?, ?";
                $params[] = $compte['company_name'];
                $params[] = $compte['status'];
            }
            
            $sql .= ") VALUES ($values)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            echo "✅ {$compte['role']} : {$compte['email']}\n";
            echo "   → Compte créé avec le mot de passe : {$compte['password']}\n";
        }
        echo "\n";
    }
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    echo "✅ TOUS LES COMPTES SONT PRÊTS !\n\n";
    
    echo "📝 COMPTES DE TEST :\n\n";
    echo "👨‍💼 ADMIN\n";
    echo "   Email    : admin@marche.local\n";
    echo "   Password : Admin123!\n";
    echo "   URL      : http://localhost:8888/marche%20local/admin/index.php\n\n";
    
    echo "🏪 VENDEUR\n";
    echo "   Email    : vendeur1@marche.local\n";
    echo "   Password : Password123!\n";
    echo "   URL      : http://localhost:8888/marche%20local/vendor/products.php\n\n";
    
    echo "🛒 CLIENT\n";
    echo "   Email    : client1@marche.local\n";
    echo "   Password : Password123!\n";
    echo "   URL      : http://localhost:8888/marche%20local/customer/products.php\n\n";
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    echo "🔐 PAGE DE CONNEXION :\n";
    echo "http://localhost:8888/marche%20local/auth/login.php\n\n";
    
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
    exit(1);
}

