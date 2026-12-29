<?php
/**
 * Classe Product - Gestion des produits
 * CRUD complet pour les produits du catalogue
 */

class Product {
    private $pdo;
    private $table = 'products';
    
    // Propriétés
    public $id;
    public $vendor_id;
    public $name;
    public $description;
    public $price;
    public $stock;
    public $category;
    public $image;
    public $created_at;
    
    /**
     * Constructeur
     * @param PDO $pdo
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Crée un nouveau produit
     * @param int $vendor_id
     * @param array $data
     * @return bool|int
     */
    public function create($vendor_id, $data) {
        try {
            $query = "INSERT INTO {$this->table} 
                      (vendor_id, name, description, price, stock, category, image) 
                      VALUES (:vendor_id, :name, :description, :price, :stock, :category, :image)";
            
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([
                ':vendor_id' => $vendor_id,
                ':name' => $data['name'],
                ':description' => $data['description'],
                ':price' => $data['price'],
                ':stock' => $data['stock'],
                ':category' => $data['category'],
                ':image' => $data['image'] ?? null
            ]);
            
            return $result ? $this->pdo->lastInsertId() : false;
            
        } catch (PDOException $e) {
            error_log("Erreur Product create: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un produit par ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        try {
            $query = "SELECT p.*, v.business_name as vendor_name 
                      FROM {$this->table} p 
                      LEFT JOIN vendors v ON p.vendor_id = v.id 
                      WHERE p.id = :id LIMIT 1";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Erreur getById: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère tous les produits avec pagination
     * @param int $limit
     * @param int $offset
     * @param string|null $category
     * @param string|null $search
     * @return array
     */
    public function getAll($limit = 20, $offset = 0, $category = null, $search = null) {
        try {
            $query = "SELECT p.*, v.business_name as vendor_name 
                      FROM {$this->table} p 
                      LEFT JOIN vendors v ON p.vendor_id = v.id 
                      WHERE v.status = 'approved'";
            
            $params = [];
            
            if ($category) {
                $query .= " AND p.category = :category";
                $params[':category'] = $category;
            }
            
            if ($search) {
                $query .= " AND (p.name LIKE :search OR p.description LIKE :search)";
                $params[':search'] = "%{$search}%";
            }
            
            $query .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->pdo->prepare($query);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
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
     * Récupère les produits d'un vendeur spécifique
     * @param int $vendor_id
     * @return array
     */
    public function getByVendor($vendor_id) {
        try {
            $query = "SELECT * FROM {$this->table} 
                      WHERE vendor_id = :vendor_id 
                      ORDER BY created_at DESC";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':vendor_id' => $vendor_id]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erreur getByVendor: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Met à jour un produit
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        try {
            $query = "UPDATE {$this->table} 
                      SET name = :name,
                          description = :description,
                          price = :price,
                          stock = :stock,
                          category = :category";
            
            $params = [
                ':name' => $data['name'],
                ':description' => $data['description'],
                ':price' => $data['price'],
                ':stock' => $data['stock'],
                ':category' => $data['category'],
                ':id' => $id
            ];
            
            // Mise à jour de l'image si fournie
            if (isset($data['image']) && !empty($data['image'])) {
                $query .= ", image = :image";
                $params[':image'] = $data['image'];
            }
            
            $query .= " WHERE id = :id";
            
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute($params);
            
        } catch (PDOException $e) {
            error_log("Erreur update: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Met à jour le stock d'un produit
     * @param int $id
     * @param int $quantity Quantité à retirer (positif) ou ajouter (négatif)
     * @return bool
     */
    public function updateStock($id, $quantity) {
        try {
            $query = "UPDATE {$this->table} 
                      SET stock = stock - :quantity 
                      WHERE id = :id AND stock >= :quantity";
            
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute([
                ':quantity' => $quantity,
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur updateStock: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprime un produit
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        try {
            $query = "DELETE FROM {$this->table} WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute([':id' => $id]);
            
        } catch (PDOException $e) {
            error_log("Erreur delete: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère toutes les catégories disponibles
     * @return array
     */
    public function getCategories() {
        try {
            $query = "SELECT DISTINCT p.category FROM {$this->table} p 
                      LEFT JOIN vendors v ON p.vendor_id = v.id 
                      WHERE p.category IS NOT NULL AND v.status = 'approved' 
                      ORDER BY p.category ASC";
            
            $stmt = $this->pdo->query($query);
            
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
            
        } catch (PDOException $e) {
            error_log("Erreur getCategories: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Compte le nombre total de produits
     * @param string|null $category
     * @param string|null $search
     * @return int
     */
    public function count($category = null, $search = null) {
        try {
            $query = "SELECT COUNT(*) FROM {$this->table} p 
                      LEFT JOIN vendors v ON p.vendor_id = v.id 
                      WHERE v.status = 'approved'";
            
            $params = [];
            
            if ($category) {
                $query .= " AND p.category = :category";
                $params[':category'] = $category;
            }
            
            if ($search) {
                $query .= " AND (p.name LIKE :search OR p.description LIKE :search)";
                $params[':search'] = "%{$search}%";
            }
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            
            return (int) $stmt->fetchColumn();
            
        } catch (PDOException $e) {
            error_log("Erreur count: " . $e->getMessage());
            return 0;
        }
    }
}




