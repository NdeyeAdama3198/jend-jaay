<?php
/**
 * Classe Vendor - Gestion des vendeurs
 * Gère les profils et l'approbation des vendeurs
 */

class Vendor {
    private $pdo;
    private $table = 'vendors';
    
    // Propriétés
    public $id;
    public $user_id;
    public $business_name;
    public $description;
    public $phone;
    public $address;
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
     * Crée un nouveau profil vendeur
     * @param int $user_id
     * @param array $data
     * @return bool|int
     */
    public function create($user_id, $data) {
        try {
            $query = "INSERT INTO {$this->table} 
                      (user_id, business_name, description, phone, address, status) 
                      VALUES (:user_id, :business_name, :description, :phone, :address, 'pending')";
            
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([
                ':user_id' => $user_id,
                ':business_name' => $data['business_name'],
                ':description' => $data['description'],
                ':phone' => $data['phone'],
                ':address' => $data['address']
            ]);
            
            return $result ? $this->pdo->lastInsertId() : false;
            
        } catch (PDOException $e) {
            error_log("Erreur Vendor create: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un vendeur par user_id
     * @param int $user_id
     * @return array|false
     */
    public function getByUserId($user_id) {
        try {
            $query = "SELECT v.*, u.email 
                      FROM {$this->table} v 
                      JOIN users u ON v.user_id = u.id 
                      WHERE v.user_id = :user_id LIMIT 1";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Erreur getByUserId: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un vendeur par ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        try {
            $query = "SELECT v.*, u.email 
                      FROM {$this->table} v 
                      JOIN users u ON v.user_id = u.id 
                      WHERE v.id = :id LIMIT 1";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Erreur getById: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère tous les vendeurs avec filtre de statut optionnel
     * @param string|null $status
     * @return array
     */
    public function getAll($status = null) {
        try {
            $query = "SELECT v.*, u.email 
                      FROM {$this->table} v 
                      JOIN users u ON v.user_id = u.id";
            
            if ($status) {
                $query .= " WHERE v.status = :status";
            }
            
            $query .= " ORDER BY v.created_at DESC";
            
            $stmt = $this->pdo->prepare($query);
            
            if ($status) {
                $stmt->execute([':status' => $status]);
            } else {
                $stmt->execute();
            }
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erreur getAll: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Met à jour le statut d'un vendeur
     * @param int $id
     * @param string $status (pending, approved, rejected)
     * @return bool
     */
    public function updateStatus($id, $status) {
        try {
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
     * Met à jour le profil du vendeur
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        try {
            $query = "UPDATE {$this->table} 
                      SET business_name = :business_name,
                          description = :description,
                          phone = :phone,
                          address = :address
                      WHERE id = :id";
            
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute([
                ':business_name' => $data['business_name'],
                ':description' => $data['description'],
                ':phone' => $data['phone'],
                ':address' => $data['address'],
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur update: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Compte le nombre de vendeurs par statut
     * @return array
     */
    public function countByStatus() {
        try {
            $query = "SELECT status, COUNT(*) as count 
                      FROM {$this->table} 
                      GROUP BY status";
            
            $stmt = $this->pdo->query($query);
            $results = $stmt->fetchAll();
            
            $counts = [
                'pending' => 0,
                'approved' => 0,
                'rejected' => 0
            ];
            
            foreach ($results as $row) {
                $counts[$row['status']] = $row['count'];
            }
            
            return $counts;
            
        } catch (PDOException $e) {
            error_log("Erreur countByStatus: " . $e->getMessage());
            return [];
        }
    }
}




