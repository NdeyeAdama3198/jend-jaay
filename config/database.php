<?php
/**
 * Configuration de la base de données
 * Connexion PDO sécurisée avec gestion d'erreurs
 */

class Database {
    // Paramètres de connexion
    private $host = 'localhost';
    private $db_name = 'marche_local';
    private $username = 'root';
    private $password = 'root'; // Changez selon votre config MAMP
    private $charset = 'utf8mb4';
    private $port = 8889;
    
    private $pdo = null;
    private $error = null;
    
    /**
     * Établit la connexion à la base de données
     * @return PDO|null
     */
    public function connect() {
        if ($this->pdo !== null) {
            return $this->pdo;
        }
        
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => true
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            return $this->pdo;
            
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            error_log("Erreur de connexion DB: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Retourne la dernière erreur
     * @return string|null
     */
    public function getError() {
        return $this->error;
    }
}




