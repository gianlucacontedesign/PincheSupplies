<?php
// ⚠️ DESACTIVADO PARA EVITAR CONFLICTOS CON CATEGORÍAS PERSONALIZADAS
echo "❌ SCRIPT DESACTIVADO - El usuario gestiona sus propios productos\n";
exit;

session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Productos de prueba
    $productos = [
        [
            'id' => 1001,
            'nombre' => 'Máquina Rotativa Premium',
            'descripcion' => 'Máquina profesional para tatuajes con motor rotativo de alta precisión. Ideal para líneas y sombreado.',
            'precio' => 85000.00,
            'stock' => 10,
            'categoria_id' => 1,
            'imagen' => 'images/default-product.svg',
            'activo' => 1,
            'destacado' => 1
        ],
        [
            'id' => 1002,
            'nombre' => 'Set de Tintas Kuro Sumi',
            'descripcion' => 'Set completo de 12 tintas profesionales de alta calidad. Colores vibrantes y duraderos.',
            'precio' => 45000.00,
            'stock' => 25,
            'categoria_id' => 2,
            'imagen' => 'images/default-product.svg',
            'activo' => 1,
            'destacado' => 1
        ],
        [
            'id' => 1003,
            'nombre' => 'Cartuchos RL 0.30mm',
            'descripcion' => 'Caja de 20 cartuchos redondos para líneas finas. Esterilizados y listos para usar.',
            'precio' => 12500.00,
            'stock' => 50,
            'categoria_id' => 4,
            'imagen' => 'images/default-product.svg',
            'activo' => 1,
            'destacado' => 0
        ],
        [
            'id' => 1004,
            'nombre' => 'Crema Cicatrizante',
            'descripcion' => 'Crema post-tatuaje para una cicatrización perfecta. Con ingredientes naturales.',
            'precio' => 8500.00,
            'stock' => 30,
            'categoria_id' => 6,
            'imagen' => 'images/default-product.svg',
            'activo' => 1,
            'destacado' => 0
        ],
        [
            'id' => 1005,
            'nombre' => 'Termo Copiadora',
            'descripcion' => 'Máquina para transferir diseños al papel transfer. Calidad profesional.',
            'precio' => 125000.00,
            'stock' => 5,
            'categoria_id' => 7,
            'imagen' => 'images/default-product.svg',
            'activo' => 1,
            'destacado' => 1
        ],
        [
            'id' => 1006,
            'nombre' => 'Grip Ergonómico',
            'descripcion' => 'Grip antideslizante de silicona para mayor comodidad durante largas sesiones.',
            'precio' => 5500.00,
            'stock' => 40,
            'categoria_id' => 5,
            'imagen' => 'images/default-product.svg',
            'activo' => 1,
            'destacado' => 0
        ]
    ];

    // Insertar productos usando INSERT ... ON DUPLICATE KEY UPDATE
    $stmt = $db->prepare("
        INSERT INTO productos (id, nombre, descripcion, precio, stock, categoria_id, imagen, activo, destacado) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            nombre = VALUES(nombre),
            descripcion = VALUES(descripcion),
            precio = VALUES(precio),
            stock = VALUES(stock),
            categoria_id = VALUES(categoria_id),
            imagen = VALUES(imagen),
            activo = VALUES(activo),
            destacado = VALUES(destacado)
    ");

    $insertados = 0;
    foreach ($productos as $producto) {
        $stmt->execute([
            $producto['id'],
            $producto['nombre'],
            $producto['descripcion'],
            $producto['precio'],
            $producto['stock'],
            $producto['categoria_id'],
            $producto['imagen'],
            $producto['activo'],
            $producto['destacado']
        ]);
        $insertados++;
    }

    echo json_encode([
        'success' => true,
        'message' => "$insertados productos de prueba insertados/actualizados correctamente",
        'productos' => $productos
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>