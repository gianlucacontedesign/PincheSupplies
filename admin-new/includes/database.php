<?php
/**
 * CONFIGURACIÓN DE BASE DE DATOS - PANEL ADMIN NUEVO
 * Usa la misma configuración que tu proyecto existente
 */

class DatabaseConfig {
    
    private $host = 'db';
    private $db_name = 'pinche_supplies';
    private $username = 'root';
    private $password = 'pinche123';
    private $charset = 'utf8mb4';
    private $pdo;
    
    /**
     * Obtener conexión PDO
     */
    public function getConnection() {
        if ($this->pdo === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
                
            } catch (PDOException $e) {
                throw new Exception("Error de conexión a base de datos: " . $e->getMessage());
            }
        }
        
        return $this->pdo;
    }
}

/**
 * Función helper para obtener conexión rápida
 */
function getDB() {
    static $db = null;
    if ($db === null) {
        $config = new DatabaseConfig();
        $db = $config->getConnection();
    }
    return $db;
}
?>