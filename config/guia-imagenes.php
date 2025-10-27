<?php
require_once 'config/database.php';

echo "<!DOCTYPE html>";
echo "<html lang='es'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>🖼️ Guía de Imágenes - Pinche Supplies</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>";
echo "</head>";
echo "<body class='bg-light'>";

echo "<div class='container my-5'>";
echo "<div class='row justify-content-center'>";
echo "<div class='col-lg-10'>";

echo "<div class='card shadow'>";
echo "<div class='card-header bg-primary text-white'>";
echo "<h2 class='mb-0'><i class='fas fa-camera me-2'></i>🖼️ Guía: ¿Dónde Guardar las Imágenes?</h2>";
echo "</div>";

echo "<div class='card-body'>";

// Paso 1
echo "<div class='alert alert-success border-left-success'>";
echo "<h4><i class='fas fa-check-circle text-success me-2'></i>✅ PROCESO RECOMENDADO (Automático)</h4>";
echo "<p class='mb-2'><strong>1. Ve al Panel de Administración:</strong></p>";
echo "<p class='ms-3'><a href='admin/' class='btn btn-primary'><i class='fas fa-cog me-1'></i> Ir al Panel Admin</a></p>";
echo "<p class='mb-2'><strong>2. En el panel:</strong></p>";
echo "<ul class='ms-3'>";
echo "<li>Haz clic en <strong>\"Productos\"</strong></li>";
echo "<li>Crea un nuevo producto o edita uno existente</li>";
echo "<li>En el campo <strong>\"Imagen del Producto\"</strong> selecciona tu archivo</li>";
echo "<li>Haz clic en <strong>\"Crear/Actualizar Producto\"</strong></li>";
echo "</ul>";
echo "<p class='mb-0'><strong>¡Listo!</strong> La imagen se guarda automáticamente en la ubicación correcta.</p>";
echo "</div>";

// Información técnica
echo "<div class='row mt-4'>";
echo "<div class='col-md-6'>";
echo "<div class='card border-info'>";
echo "<div class='card-header bg-info text-white'>";
echo "<h5 class='mb-0'><i class='fas fa-folder me-2'></i>📁 Ubicación Técnica</h5>";
echo "</div>";
echo "<div class='card-body'>";
echo "<p><strong>Las imágenes se guardan en:</strong></p>";
echo "<code>/workspace/uploads/productos/</code>";

// Verificar estado de la carpeta
$upload_dir = 'uploads/productos/';
$dir_exists = is_dir($upload_dir);
$dir_writable = is_writable($upload_dir);

echo "<p class='mt-3'><strong>Estado actual:</strong></p>";
echo "<ul class='list-unstyled'>";
echo "<li>" . ($dir_exists ? "<i class='fas fa-check text-success'></i>" : "<i class='fas fa-times text-danger'></i>") . " Carpeta existe</li>";
echo "<li>" . ($dir_writable ? "<i class='fas fa-check text-success'></i>" : "<i class='fas fa-times text-danger'></i>") . " Carpeta escribible</li>";
echo "</ul>";

echo "</div>";
echo "</div>";
echo "</div>";

echo "<div class='col-md-6'>";
echo "<div class='card border-warning'>";
echo "<div class='card-header bg-warning text-dark'>";
echo "<h5 class='mb-0'><i class='fas fa-image me-2'></i>🖼️ Formatos Soportados</h5>";
echo "</div>";
echo "<div class='card-body'>";
echo "<ul class='list-unstyled'>";
echo "<li><i class='fas fa-check text-success me-2'></i>JPG / JPEG</li>";
echo "<li><i class='fas fa-check text-success me-2'></i>PNG</li>";
echo "<li><i class='fas fa-check text-success me-2'></i>GIF</li>";
echo "<li><i class='fas fa-check text-success me-2'></i>WEBP</li>";
echo "</ul>";
echo "<p class='text-muted mb-0'><small>Tamaño recomendado: máximo 2MB</small></p>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";

// Productos actuales
echo "<div class='card border-secondary mt-4'>";
echo "<div class='card-header bg-secondary text-white'>";
echo "<h5 class='mb-0'><i class='fas fa-list me-2'></i>📦 Estado Actual de Productos</h5>";
echo "</div>";
echo "<div class='card-body'>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM productos");
    $total_productos = $stmt->fetch()['total'];
    
    $stmt = $db->query("SELECT COUNT(*) as con_imagen FROM productos WHERE imagen IS NOT NULL AND imagen != ''");
    $productos_con_imagen = $stmt->fetch()['con_imagen'];
    
    echo "<div class='row text-center'>";
    echo "<div class='col-md-4'>";
    echo "<div class='card bg-light'>";
    echo "<div class='card-body'>";
    echo "<h3 class='text-primary'>{$total_productos}</h3>";
    echo "<p class='mb-0'>Total Productos</p>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    
    echo "<div class='col-md-4'>";
    echo "<div class='card bg-light'>";
    echo "<div class='card-body'>";
    echo "<h3 class='text-success'>{$productos_con_imagen}</h3>";
    echo "<p class='mb-0'>Con Imagen</p>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    
    $sin_imagen = $total_productos - $productos_con_imagen;
    echo "<div class='col-md-4'>";
    echo "<div class='card bg-light'>";
    echo "<div class='card-body'>";
    echo "<h3 class='text-warning'>{$sin_imagen}</h3>";
    echo "<p class='mb-0'>Sin Imagen</p>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-exclamation-triangle me-2'></i>Error al conectar con la base de datos: " . $e->getMessage();
    echo "</div>";
}

echo "</div>";
echo "</div>";

// Links útiles
echo "<div class='card border-primary mt-4'>";
echo "<div class='card-header bg-primary text-white'>";
echo "<h5 class='mb-0'><i class='fas fa-link me-2'></i>🔗 Enlaces Útiles</h5>";
echo "</div>";
echo "<div class='card-body'>";
echo "<div class='row'>";
echo "<div class='col-md-4 mb-2'>";
echo "<a href='admin/' class='btn btn-outline-primary w-100'>";
echo "<i class='fas fa-cog me-2'></i>Panel Admin";
echo "</a>";
echo "</div>";
echo "<div class='col-md-4 mb-2'>";
echo "<a href='productos.php' class='btn btn-outline-success w-100'>";
echo "<i class='fas fa-box me-2'></i>Ver Productos";
echo "</a>";
echo "</div>";
echo "<div class='col-md-4 mb-2'>";
echo "<a href='index.php' class='btn btn-outline-info w-100'>";
echo "<i class='fas fa-home me-2'></i>Página Principal";
echo "</a>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";

echo "</div>"; // card-body
echo "</div>"; // card
echo "</div>"; // col
echo "</div>"; // row
echo "</div>"; // container

echo "<footer class='text-center py-4'>";
echo "<p class='text-muted'>&copy; 2025 Pinche Supplies - Sistema de Gestión de Imágenes</p>";
echo "</footer>";

echo "</body>";
echo "</html>";
?>