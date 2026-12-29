<?php
/**
 * Classe User - Gestion des utilisateurs
 * Gère l'authentification et les opérations CRUD sur les utilisateurs
 */

class User {
    private $pdo;
    private $table = 'users';
    
    // Propriétés
    public $id;
    public $email;
    public $password;
    public $role;
    public $created_at;
    
    /**
     * Constructeur
     * @param PDO $pdo Connexion à la base de données
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Inscription d'un nouvel utilisateur
     * @param string $email
     * @param string $password
     * @param string $role
     * @return bool|int ID de l'utilisateur créé ou false
     */
    public function register($email, $password, $role = 'customer') {
        try {
            // Vérification si l'email existe déjà
            if ($this->emailExists($email)) {
                return false;
            }
            
            // Hashage sécurisé du mot de passe
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $query = "INSERT INTO {$this->table} (email, password, role) 
                      VALUES (:email, :password, :role)";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([
                ':email' => $email,
                ':password' => $hashedPassword,
                ':role' => $role
            ]);
            
            return $this->pdo->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Erreur register: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Connexion d'un utilisateur
     * @param string $email
     * @param string $password
     * @return array|false Données utilisateur ou false
     */
    public function login($email, $password) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':email' => $email]);
            
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Ne pas retourner le mot de passe
                unset($user['password']);
                return $user;
            }
            
            return false;
            
        } catch (PDOException $e) {
            error_log("Erreur login: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Vérifie si un email existe déjà
     * @param string $email
     * @return bool
     */
    public function emailExists($email) {
        try {
            $query = "SELECT id FROM {$this->table} WHERE email = :email LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':email' => $email]);
            
            return $stmt->fetch() !== false;
            
        } catch (PDOException $e) {
            error_log("Erreur emailExists: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un utilisateur par son ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        try {
            $query = "SELECT id, email, role, created_at FROM {$this->table} WHERE id = :id LIMIT 1";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Erreur getById: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère tous les utilisateurs
     * @return array
     */
    public function getAll() {
        try {
            $query = "SELECT id, email, role, created_at FROM {$this->table} ORDER BY created_at DESC";
            $stmt = $this->pdo->query($query);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erreur getAll: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Met à jour le rôle d'un utilisateur
     * @param int $id
     * @param string $role
     * @return bool
     */
    public function updateRole($id, $role) {
        try {
            $query = "UPDATE {$this->table} SET role = :role WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute([
                ':role' => $role,
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur updateRole: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprime un utilisateur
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
}




