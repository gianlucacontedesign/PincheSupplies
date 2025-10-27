<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        // Para sandbox - usar SQLite como alternativa rápida
        if (file_exists('/workspace/database.sqlite')) {
            $this->host = 'sqlite:/workspace/database.sqlite';
            $this->db_name = null;
            $this->username = null;
            $this->password = null;
        } else {
            // Fallback a configuración MySQL local
            $this->host = $_ENV['DB_HOST'] ?? 'localhost';
            $this->db_name = $_ENV['DB_NAME'] ?? 'pinche_supplies';
            $this->username = $_ENV['DB_USER'] ?? 'root';
            $this->password = $_ENV['DB_PASSWORD'] ?? '';
        }
    }

    public function getConnection() {
        $this->conn = null;
        
        try {
            if (strpos($this->host, 'sqlite:') === 0) {
                // Conexión SQLite
                $this->conn = new PDO($this->host, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } else {
                // Conexión MySQL
                $this->conn = new PDO(
                    "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            }
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
    
    public function testConnection() {
        $conn = $this->getConnection();
        if ($conn) {
            echo "✅ Conexión exitosa a la base de datos!";
            return true;
        } else {
            echo "❌ Error en la conexión a la base de datos!";
            return false;
        }
    }
}
?>