<?php
/**
 * Classe Order - Gestion des commandes
 * Gère le processus complet de commande
 */

class Order {
    private $pdo;
    private $table = 'orders';
    private $items_table = 'order_items';
    
    // Propriétés
    public $id;
    public $customer_id;
    public $total_amount;
    public $status;
    public $created_at;
    
    /**
     * Constructeur
     * @param PDO $pdo
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Crée une nouvelle commande avec ses articles
     * @param int|null $customer_id
     * @param array $cart_items
     * @param float $total_amount
     * @param array|null $guest_info Informations client invité (name, phone, email, address)
     * @return bool|int
     */
    public function create($customer_id, $cart_items, $total_amount, $guest_info = null) {
        try {
            $this->pdo->beginTransaction();
            
            // Créer la commande (avec ou sans infos invité)
            if ($guest_info) {
                $query = "INSERT INTO {$this->table} 
                          (customer_id, total_amount, status, guest_name, guest_phone, guest_email, guest_address) 
                          VALUES (:customer_id, :total_amount, 'pending', :guest_name, :guest_phone, :guest_email, :guest_address)";
                
                $stmt = $this->pdo->prepare($query);
                $stmt->execute([
                    ':customer_id' => $customer_id,
                    ':total_amount' => $total_amount,
                    ':guest_name' => $guest_info['name'] ?? null,
                    ':guest_phone' => $guest_info['phone'] ?? null,
                    ':guest_email' => $guest_info['email'] ?? null,
                    ':guest_address' => $guest_info['address'] ?? null
                ]);
            } else {
                $query = "INSERT INTO {$this->table} (customer_id, total_amount, status) 
                          VALUES (:customer_id, :total_amount, 'pending')";
                
                $stmt = $this->pdo->prepare($query);
                $stmt->execute([
                    ':customer_id' => $customer_id,
                    ':total_amount' => $total_amount
                ]);
            }
            
            $order_id = $this->pdo->lastInsertId();
            
            // Ajouter les articles de la commande
            $query_items = "INSERT INTO {$this->items_table} 
                           (order_id, product_id, vendor_id, quantity, price) 
                           VALUES (:order_id, :product_id, :vendor_id, :quantity, :price)";
            
            $stmt_items = $this->pdo->prepare($query_items);
            
            foreach ($cart_items as $item) {
                // Vérifier que toutes les clés nécessaires existent
                if (!isset($item['product_id']) || !isset($item['vendor_id']) || 
                    !isset($item['quantity']) || !isset($item['price'])) {
                    error_log("Item invalide dans le panier: " . print_r($item, true));
                    continue; // Passer à l'article suivant
                }
                
                $stmt_items->execute([
                    ':order_id' => $order_id,
                    ':product_id' => $item['product_id'],
                    ':vendor_id' => $item['vendor_id'],
                    ':quantity' => $item['quantity'],
                    ':price' => $item['price']
                ]);
                
                // Mettre à jour le stock du produit
                $update_stock = "UPDATE products SET stock = stock - :quantity 
                                WHERE id = :product_id AND stock >= :quantity";
                $stmt_stock = $this->pdo->prepare($update_stock);
                $result = $stmt_stock->execute([
                    ':quantity' => $item['quantity'],
                    ':product_id' => $item['product_id']
                ]);
                
                // Si le stock est insuffisant, annuler la transaction
                if (!$result || $stmt_stock->rowCount() === 0) {
                    $this->pdo->rollBack();
                    return false;
                }
            }
            
            $this->pdo->commit();
            return $order_id;
            
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Erreur Order create: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère une commande par ID avec ses articles
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        try {
            // Récupérer la commande (avec ou sans compte client)
            $query = "SELECT o.*, u.email as customer_email, u.username as customer_name 
                      FROM {$this->table} o 
                      LEFT JOIN users u ON o.customer_id = u.id 
                      WHERE o.id = :id LIMIT 1";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':id' => $id]);
            
            $order = $stmt->fetch();
            
            if (!$order) {
                return false;
            }
            
            // Récupérer les articles de la commande
            $order['items'] = $this->getOrderItems($id);
            
            return $order;
            
        } catch (PDOException $e) {
            error_log("Erreur getById: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère les articles d'une commande
     * @param int $order_id
     * @return array
     */
    public function getOrderItems($order_id) {
        try {
            $query = "SELECT oi.*, p.name as product_name, p.image, v.business_name as vendor_name 
                      FROM {$this->items_table} oi 
                      JOIN products p ON oi.product_id = p.id 
                      JOIN vendors v ON oi.vendor_id = v.id 
                      WHERE oi.order_id = :order_id";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':order_id' => $order_id]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erreur getOrderItems: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère les commandes d'un client
     * @param int $customer_id
     * @return array
     */
    public function getByCustomer($customer_id) {
        try {
            $query = "SELECT * FROM {$this->table} 
                      WHERE customer_id = :customer_id 
                      ORDER BY created_at DESC";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':customer_id' => $customer_id]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erreur getByCustomer: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère les commandes d'un vendeur
     * @param int $vendor_id
     * @return array
     */
    public function getByVendor($vendor_id) {
        try {
            $query = "SELECT DISTINCT o.*, u.email as customer_email, u.username as customer_name 
                      FROM {$this->table} o 
                      JOIN {$this->items_table} oi ON o.id = oi.order_id 
                      LEFT JOIN users u ON o.customer_id = u.id 
                      WHERE oi.vendor_id = :vendor_id 
                      ORDER BY o.created_at DESC";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':vendor_id' => $vendor_id]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erreur getByVendor: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère toutes les commandes
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAll($limit = 50, $offset = 0) {
        try {
            $query = "SELECT o.*, u.email as customer_email, u.username as customer_name 
                      FROM {$this->table} o 
                      LEFT JOIN users u ON o.customer_id = u.id 
                      ORDER BY o.created_at DESC 
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erreur getAll: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Met à jour le statut d'une commande
     * @param int $id
     * @param string $status
     * @return bool
     */
    public function updateStatus($id, $status) {
        try {
            $allowed_statuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
            
            if (!in_array($status, $allowed_statuses)) {
                return false;
            }
            
            $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute([
                ':status' => $status,
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur updateStatus: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Compte les commandes par statut
     * @return array
     */
    public function countByStatus() {
        try {
            $query = "SELECT status, COUNT(*) as count 
                      FROM {$this->table} 
                      GROUP BY status";
            
            $stmt = $this->pdo->query($query);
            $results = $stmt->fetchAll();
            
            $counts = [];
            foreach ($results as $row) {
                $counts[$row['status']] = $row['count'];
            }
            
            return $counts;
            
        } catch (PDOException $e) {
            error_log("Erreur countByStatus: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Calcule le total des ventes
     * @param int|null $vendor_id
     * @return float
     */
    public function getTotalSales($vendor_id = null) {
        try {
            if ($vendor_id) {
                $query = "SELECT SUM(oi.quantity * oi.price) as total 
                          FROM {$this->items_table} oi 
                          JOIN {$this->table} o ON oi.order_id = o.id 
                          WHERE oi.vendor_id = :vendor_id 
                          AND o.status NOT IN ('cancelled')";
                
                $stmt = $this->pdo->prepare($query);
                $stmt->execute([':vendor_id' => $vendor_id]);
            } else {
                $query = "SELECT SUM(total_amount) as total 
                          FROM {$this->table} 
                          WHERE status NOT IN ('cancelled')";
                
                $stmt = $this->pdo->query($query);
            }
            
            $result = $stmt->fetch();
            return $result['total'] ? (float) $result['total'] : 0;
            
        } catch (PDOException $e) {
            error_log("Erreur getTotalSales: " . $e->getMessage());
            return 0;
        }
    }
}




