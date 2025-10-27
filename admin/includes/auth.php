<?php
/**
 * SISTEMA DE AUTENTICACIÓN - PANEL ADMIN NUEVO
 * Seguridad mejorada con hash de contraseñas
 */

require_once __DIR__ . '/database.php';

class AdminAuth {
    
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Iniciar sesión de administrador
     */
    public function login($usuario, $password) {
        try {
            $stmt = $this->db->prepare("
                SELECT id, usuario, password_hash, nombre_completo, email, activo 
                FROM usuarios_admin 
                WHERE usuario = ? AND activo = 1
            ");
            $stmt->execute([$usuario]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Actualizar último acceso
                $this->updateLastAccess($user['id']);
                
                // Crear sesión
                session_start();
                session_regenerate_id(true);
                
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_usuario'] = $user['usuario'];
                $_SESSION['admin_nombre'] = $user['nombre_completo'];
                $_SESSION['admin_email'] = $user['email'];
                $_SESSION['admin_logged'] = true;
                $_SESSION['login_time'] = time();
                
                return [
                    'success' => true,
                    'message' => 'Login exitoso',
                    'user' => [
                        'id' => $user['id'],
                        'usuario' => $user['usuario'],
                        'nombre' => $user['nombre_completo']
                    ]
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos'
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error del sistema: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Verificar si el usuario está logueado
     */
    public function isLoggedIn() {
        session_start();
        
        if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
            return false;
        }
        
        // Verificar timeout de sesión (4 horas)
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > 14400) {
            $this->logout();
            return false;
        }
        
        return true;
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        session_start();
        session_destroy();
        session_start();
        session_regenerate_id(true);
    }
    
    /**
     * Obtener información del usuario logueado
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['admin_id'] ?? null,
            'usuario' => $_SESSION['admin_usuario'] ?? null,
            'nombre' => $_SESSION['admin_nombre'] ?? null,
            'email' => $_SESSION['admin_email'] ?? null
        ];
    }
    
    /**
     * Actualizar último acceso
     */
    private function updateLastAccess($userId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE usuarios_admin 
                SET ultimo_acceso = datetime('now') 
                WHERE id = ?
            ");
            $stmt->execute([$userId]);
        } catch (Exception $e) {
            // Log error but don't fail login
            error_log("Error updating last access: " . $e->getMessage());
        }
    }
    
    /**
     * Cambiar contraseña
     */
    public function changePassword($usuarioId, $nuevaPassword) {
        try {
            $hash = password_hash($nuevaPassword, PASSWORD_DEFAULT);
            
            $stmt = $this->db->prepare("
                UPDATE usuarios_admin 
                SET password_hash = ? 
                WHERE id = ?
            ");
            $stmt->execute([$hash, $usuarioId]);
            
            return [
                'success' => true,
                'message' => 'Contraseña actualizada exitosamente'
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al actualizar contraseña: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Crear nuevo usuario administrador
     */
    public function createUser($usuario, $password, $nombreCompleto, $email) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $this->db->prepare("
                INSERT INTO usuarios_admin (usuario, password_hash, nombre_completo, email) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$usuario, $hash, $nombreCompleto, $email]);
            
            return [
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'user_id' => $this->db->lastInsertId()
            ];
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                return [
                    'success' => false,
                    'message' => 'El usuario o email ya existe'
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Error al crear usuario: ' . $e->getMessage()
            ];
        }
    }
}

// Función helper para verificar autenticación
function requireAuth() {
    $auth = new AdminAuth();
    if (!$auth->isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
    return $auth->getCurrentUser();
}

// Función helper para redireccionar si ya está logueado
function redirectIfLoggedIn() {
    $auth = new AdminAuth();
    if ($auth->isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}
?>