-- ============================================
-- Script de création de la base de données
-- Marché Local - Système de gestion de marché
-- ============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS venus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE venus;

-- ============================================
-- Table: users
-- Gestion des utilisateurs du système
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'vendor', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: vendors
-- Informations sur les vendeurs
-- ============================================
CREATE TABLE IF NOT EXISTS vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    business_name VARCHAR(255) NOT NULL,
    description TEXT,
    phone VARCHAR(20),
    address TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: products
-- Catalogue de produits
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category VARCHAR(100),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE CASCADE,
    INDEX idx_vendor_id (vendor_id),
    INDEX idx_category (category),
    INDEX idx_price (price),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: orders
-- Commandes clients
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_customer_id (customer_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: order_items
-- Détails des articles commandés
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    vendor_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id),
    INDEX idx_vendor_id (vendor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: payments
-- Transactions de paiement
-- ============================================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_status (status),
    INDEX idx_transaction_id (transaction_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insertion des données de test
-- ============================================

-- Utilisateur administrateur par défaut
-- Email: admin@marche.local
-- Mot de passe: Admin123!
INSERT INTO users (email, password, role) VALUES 
('admin@marche.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Vendeurs de test
-- Mot de passe pour tous: Password123!
INSERT INTO users (email, password, role) VALUES 
('vendeur1@marche.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor'),
('vendeur2@marche.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor');

-- Clients de test
INSERT INTO users (email, password, role) VALUES 
('client1@marche.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('client2@marche.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- Profils vendeurs
INSERT INTO vendors (user_id, business_name, description, phone, address, status) VALUES 
(2, 'Fruits & Légumes Bio', 'Producteur local de fruits et légumes biologiques', '0612345678', '123 Rue du Marché, 75001 Paris', 'approved'),
(3, 'Boulangerie Artisanale', 'Pain et viennoiseries fait maison', '0698765432', '456 Avenue des Artisans, 75002 Paris', 'approved');

-- Produits de test
INSERT INTO products (vendor_id, name, description, price, stock, category, image) VALUES 
-- Fruits & Légumes
(1, 'Tomates Bio', 'Tomates fraîches du jardin, cultivées sans pesticides', 3.50, 100, 'Légumes', 'tomates.jpg'),
(1, 'Carottes Bio', 'Carottes croquantes et sucrées', 2.80, 150, 'Légumes', 'carottes.jpg'),
(1, 'Pommes Golden', 'Pommes Golden juteuses', 4.20, 80, 'Fruits', 'pommes.jpg'),
(1, 'Salades Vertes', 'Salades fraîches du jour', 2.50, 60, 'Légumes', 'salades.jpg'),
-- Boulangerie
(2, 'Baguette Tradition', 'Baguette artisanale cuite au feu de bois', 1.20, 200, 'Pain', 'baguette.jpg'),
(2, 'Croissants', 'Croissants au beurre maison', 1.50, 150, 'Viennoiseries', 'croissants.jpg'),
(2, 'Pain Complet', 'Pain complet aux céréales', 3.80, 50, 'Pain', 'pain-complet.jpg'),
(2, 'Tarte aux Pommes', 'Tarte aux pommes faite maison', 12.00, 20, 'Pâtisseries', 'tarte-pommes.jpg');

-- Commandes de test
INSERT INTO orders (customer_id, total_amount, status) VALUES 
(4, 15.80, 'confirmed'),
(5, 24.50, 'delivered');

-- Articles de commande
INSERT INTO order_items (order_id, product_id, vendor_id, quantity, price) VALUES 
(1, 1, 1, 2, 3.50),
(1, 5, 2, 4, 1.20),
(1, 6, 2, 3, 1.50),
(2, 3, 1, 3, 4.20),
(2, 8, 2, 1, 12.00);

-- Paiements
INSERT INTO payments (order_id, payment_method, amount, status, transaction_id) VALUES 
(1, 'carte_bancaire', 15.80, 'completed', 'TXN_1234567890'),
(2, 'paypal', 24.50, 'completed', 'TXN_0987654321');

-- ============================================
-- Vues utiles pour les rapports
-- ============================================

-- Vue des produits avec informations vendeur
CREATE OR REPLACE VIEW v_products_full AS
SELECT 
    p.*,
    v.business_name,
    v.phone as vendor_phone,
    u.email as vendor_email
FROM products p
JOIN vendors v ON p.vendor_id = v.id
JOIN users u ON v.user_id = u.id;

-- Vue des commandes complètes
CREATE OR REPLACE VIEW v_orders_full AS
SELECT 
    o.*,
    u.email as customer_email,
    COUNT(oi.id) as items_count
FROM orders o
JOIN users u ON o.customer_id = u.id
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id;

-- ============================================
-- Fin du script
-- ============================================




