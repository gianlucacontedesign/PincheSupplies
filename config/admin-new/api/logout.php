<?php
/**
 * API LOGOUT - PANEL ADMIN NUEVO
 * Cerrar sesión de administrador
 */

require_once '../includes/auth.php';

// Solo procesar si es request válido
if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $auth = new AdminAuth();
    $auth->logout();
    
    // Redireccionar al login
    header('Location: ../login.php?message=logout_success');
    exit;
    
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
}
?>