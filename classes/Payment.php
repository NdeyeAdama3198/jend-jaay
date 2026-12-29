<?php
/**
 * Classe Payment - Gestion des paiements
 * Enregistre et suit les transactions de paiement
 */

class Payment {
    private $pdo;
    private $table = 'payments';
    
    // Propriétés
    public $id;
    public $order_id;
    public $payment_method;
    public $amount;
    public $status;
    public $transaction_id;
    public $created_at;
    
    /**
     * Constructeur
     * @param PDO $pdo
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Crée un nouveau paiement
     * @param int $order_id
     * @param array $data
     * @return bool|int
     */
    public function create($order_id, $data) {
        try {
            $query = "INSERT INTO {$this->table} 
                      (order_id, payment_method, amount, status, transaction_id) 
                      VALUES (:order_id, :payment_method, :amount, :status, :transaction_id)";
            
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([
                ':order_id' => $order_id,
                ':payment_method' => $data['payment_method'],
                ':amount' => $data['amount'],
                ':status' => $data['status'] ?? 'pending',
                ':transaction_id' => $data['transaction_id'] ?? null
            ]);
            
            return $result ? $this->pdo->lastInsertId() : false;
            
        } catch (PDOException $e) {
            error_log("Erreur Payment create: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un paiement par ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Erreur getById: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un paiement par order_id
     * @param int $order_id
     * @return array|false
     */
    public function getByOrderId($order_id) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE order_id = :order_id LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':order_id' => $order_id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Erreur getByOrderId: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Met à jour le statut d'un paiement
     * @param int $id
     * @param string $status
     * @param string|null $transaction_id
     * @return bool
     */
    public function updateStatus($id, $status, $transaction_id = null) {
        try {
            $allowed_statuses = ['pending', 'completed', 'failed'];
            
            if (!in_array($status, $allowed_statuses)) {
                return false;
            }
            
            $query = "UPDATE {$this->table} SET status = :status";
            $params = [':status' => $status, ':id' => $id];
            
            if ($transaction_id) {
                $query .= ", transaction_id = :transaction_id";
                $params[':transaction_id'] = $transaction_id;
            }
            
            $query .= " WHERE id = :id";
            
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute($params);
            
        } catch (PDOException $e) {
            error_log("Erreur updateStatus: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère tous les paiements
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAll($limit = 50, $offset = 0) {
        try {
            $query = "SELECT p.*, o.customer_id, u.email as customer_email 
                      FROM {$this->table} p 
                      JOIN orders o ON p.order_id = o.id 
                      JOIN users u ON o.customer_id = u.id 
                      ORDER BY p.created_at DESC 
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
     * Traite un paiement (simulation pour projet étudiant)
     * @param int $order_id
     * @param string $payment_method
     * @param float $amount
     * @return array
     */
    public function processPayment($order_id, $payment_method, $amount) {
        try {
            // Simulation de traitement de paiement
            // En production, vous intégreriez ici Stripe, PayPal, etc.
            
            $transaction_id = 'TXN_' . time() . '_' . rand(1000, 9999);
            
            // Simuler un succès dans 95% des cas
            $success = rand(1, 100) <= 95;
            
            $payment_data = [
                'payment_method' => $payment_method,
                'amount' => $amount,
                'status' => $success ? 'completed' : 'failed',
                'transaction_id' => $transaction_id
            ];
            
            $payment_id = $this->create($order_id, $payment_data);
            
            if ($payment_id && $success) {
                // Mettre à jour le statut de la commande
                $order = new Order($this->pdo);
                $order->updateStatus($order_id, 'confirmed');
            }
            
            return [
                'success' => $success,
                'payment_id' => $payment_id,
                'transaction_id' => $transaction_id,
                'message' => $success ? 'Paiement effectué avec succès' : 'Échec du paiement'
            ];
            
        } catch (Exception $e) {
            error_log("Erreur processPayment: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors du traitement du paiement'
            ];
        }
    }
}




