<?php
/**
 * CONFIGURACIÓN DE BASE DE DATOS - PANEL ADMIN ACTUALIZADO
 * Usa SQLite para compatibilidad con sandbox
 */

class DatabaseConfig {
    
    private $pdo;
    
    /**
     * Obtener conexión PDO - Usando SQLite
     */
    public function getConnection() {
        if ($this->pdo === null) {
            try {
                // Usar la misma base de datos SQLite que el sitio principal
                $db_path = __DIR__ . '/../../database.sqlite';
                
                if (!file_exists($db_path)) {
                    throw new Exception("Base de datos SQLite no encontrada en: " . $db_path);
                }
                
                $dsn = "sqlite:" . $db_path;
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                $this->pdo = new PDO($dsn, null, null, $options);
                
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