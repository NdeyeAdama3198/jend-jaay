-- =====================================================
-- Mise à jour pour le Sénégal - Jënd-Jaay
-- Produits sénégalais avec prix en FCFA
-- =====================================================

USE marche_local;

-- Désactiver temporairement les vérifications de clés étrangères
SET FOREIGN_KEY_CHECKS=0;

-- Mise à jour des vendeurs avec adresses sénégalaises
UPDATE vendors SET 
    business_name = 'Ferme Bio de Thiès',
    description = 'Production biologique de fruits et légumes frais dans la région de Thiès',
    phone = '+221 77 123 45 67',
    address = 'Quartier Médina, Thiès, Sénégal'
WHERE id = 1;

UPDATE vendors SET 
    business_name = 'Boulangerie Touba',
    description = 'Pain traditionnel et viennoiseries sénégalaises artisanales',
    phone = '+221 76 987 65 43',
    address = 'Plateau, Dakar, Sénégal'
WHERE id = 2;

-- Suppression des anciennes données
TRUNCATE TABLE order_items;
TRUNCATE TABLE payments;
TRUNCATE TABLE orders;
TRUNCATE TABLE products;

-- Réactiver les vérifications
SET FOREIGN_KEY_CHECKS=1;

-- Insertion de produits sénégalais avec prix en FCFA
-- Produits de la Ferme Bio de Thiès (ID 1)
INSERT INTO products (id, vendor_id, name, description, price, stock, category, image) VALUES 
(1, 1, 'Tomates fraîches', 'Tomates rouges cultivées dans la région de Thiès', 1500, 100, 'Légumes', 'tomates.jpg'),
(2, 1, 'Oignons du pays', 'Oignons frais de Gandiol, qualité supérieure', 1200, 150, 'Légumes', 'oignons.jpg'),
(3, 1, 'Mangues Kent', 'Mangues Kent sucrées de la Casamance', 2500, 80, 'Fruits', 'mangues.jpg'),
(4, 1, 'Pastèques', 'Pastèques juteuses de la vallée', 3000, 60, 'Fruits', 'pasteques.jpg'),
(5, 1, 'Bissap rouge', 'Fleurs de bissap séchées pour infusion', 800, 200, 'Épicerie', 'bissap.jpg'),
(6, 1, 'Arachides grillées', 'Arachides de Kaolack grillées traditionnellement', 1000, 150, 'Épicerie', 'arachides.jpg');

-- Produits de la Boulangerie Touba (ID 2)
INSERT INTO products (id, vendor_id, name, description, price, stock, category, image) VALUES 
(7, 2, 'Pain Tapalapa', 'Pain traditionnel sénégalais cuit au four', 500, 200, 'Pain', 'tapalapa.jpg'),
(8, 2, 'Croissants au beurre', 'Croissants frais faits maison', 750, 150, 'Viennoiseries', 'croissants.jpg'),
(9, 2, 'Pain au chocolat', 'Viennoiserie au chocolat artisanale', 800, 100, 'Viennoiseries', 'pain-chocolat.jpg'),
(10, 2, 'Beignets sucrés', 'Beignets traditionnels sénégalais', 250, 300, 'Pâtisseries', 'beignets.jpg'),
(11, 2, 'Gâteau Mburu', 'Gâteau traditionnel à la noix de coco', 5000, 20, 'Pâtisseries', 'gateau-mburu.jpg'),
(12, 2, 'Pain complet', 'Pain complet aux céréales locales', 1500, 50, 'Pain', 'pain-complet.jpg');

-- Création de commandes de test
INSERT INTO orders (id, customer_id, total_amount, status, created_at) VALUES 
(1, 4, 8500, 'confirmed', NOW()),
(2, 5, 12000, 'delivered', DATE_SUB(NOW(), INTERVAL 2 DAY));

-- Articles des commandes
INSERT INTO order_items (order_id, product_id, vendor_id, quantity, price) VALUES 
-- Commande 1
(1, 1, 1, 3, 1500),  -- 3 kg de tomates = 4500 FCFA
(1, 7, 2, 8, 500),   -- 8 pains tapalapa = 4000 FCFA
-- Commande 2
(2, 3, 1, 4, 2500),  -- 4 mangues = 10000 FCFA
(2, 10, 2, 8, 250);  -- 8 beignets = 2000 FCFA

-- Paiements
INSERT INTO payments (order_id, payment_method, amount, status, transaction_id, created_at) VALUES 
(1, 'carte_bancaire', 8500, 'completed', 'TXN_SN_001', NOW()),
(2, 'orange_money', 12000, 'completed', 'TXN_SN_002', DATE_SUB(NOW(), INTERVAL 2 DAY));

-- Afficher les statistiques
SELECT '✅ Base de données mise à jour pour le Sénégal! 🇸🇳' as Message;
SELECT 'Tous les prix sont maintenant en FCFA' as Info;
SELECT COUNT(*) as 'Nombre de produits sénégalais' FROM products;
SELECT SUM(price * stock) as 'Valeur totale du stock (FCFA)' FROM products;
