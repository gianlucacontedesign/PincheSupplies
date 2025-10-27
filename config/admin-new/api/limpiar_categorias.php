<?php
/**
 * API PARA LIMPIAR CATEGORÍAS
 * Elimina todas las categorías de la base de datos
 */

require_once '../includes/auth-simple.php';
require_once '../includes/database.php';

// Verificar autenticación
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Configurar respuesta JSON
header('Content-Type: application/json');

try {
    $db = getDB();
    
    // Contar categorías antes de eliminar
    $stmt = $db->query("SELECT COUNT(*) as count FROM categorias");
    $totalCategorias = $stmt->fetch()['count'];
    
    if ($totalCategorias == 0) {
        echo json_encode([
            'success' => true,
            'message' => 'No hay categorías para eliminar',
            'deleted' => 0
        ]);
        exit;
    }
    
    // Primero, desvincular productos de categorías
    $stmt = $db->prepare("UPDATE productos SET categoria_id = NULL WHERE categoria_id IS NOT NULL");
    $productosActualizados = $stmt->execute();
    
    // Eliminar todas las categorías
    $stmt = $db->prepare("DELETE FROM categorias");
    $resultado = $stmt->execute();
    
    if ($resultado) {
        echo json_encode([
            'success' => true,
            'message' => 'Categorías eliminadas exitosamente',
            'deleted' => $totalCategorias,
            'productos_actualizados' => $productosActualizados
        ]);
        
        // Log de la actividad
        if (function_exists('logActivity')) {
            logActivity('categorias_eliminadas', "Total eliminadas: $totalCategorias");
        }
        
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar categorías'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno: ' . $e->getMessage()
    ]);
}
?>