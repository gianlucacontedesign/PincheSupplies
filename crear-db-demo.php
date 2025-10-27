<?php
// Crear base de datos SQLite con datos de ejemplo para el menú jerárquico

try {
    // Crear conexión SQLite
    $db = new PDO('sqlite:/workspace/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "🔧 Creando base de datos SQLite...\n";
    
    // Crear tabla categorias
    $db->exec("
        CREATE TABLE IF NOT EXISTS categorias (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL,
            parent_id INTEGER NULL,
            activo INTEGER DEFAULT 1,
            orden INTEGER DEFAULT 0,
            FOREIGN KEY (parent_id) REFERENCES categorias (id)
        )
    ");
    
    // Limpiar datos existentes
    $db->exec("DELETE FROM categorias");
    
    // Insertar categorías principales
    $categorias_principales = [
        [1, 'Máquinas de Tatuar', null, 1, 1],
        [2, 'Tintas', null, 1, 2],
        [3, 'Agujas', null, 1, 3],
        [4, 'Cartuchos', null, 1, 4],
        [5, 'Accesorios', null, 1, 5],
        [6, 'Cuidado Posterior', null, 1, 6]
    ];
    
    $stmt = $db->prepare("INSERT INTO categorias (id, nombre, parent_id, activo, orden) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($categorias_principales as $categoria) {
        $stmt->execute($categoria);
    }
    
    // Insertar subcategorías
    $subcategorias = [
        // Máquinas de Tatuar
        [7, 'Rotativas', 1, 1, 1],
        [8, 'Bobinas', 1, 1, 2],
        [9, 'Pen Style', 1, 1, 3],
        
        // Tintas
        [10, 'Intenze', 2, 1, 1],
        [11, 'Eternal Ink', 2, 1, 2],
        [12, 'Kuro Sumi', 2, 1, 3],
        [13, 'World Famous', 2, 1, 4],
        
        // Agujas
        [14, 'Liner', 3, 1, 1],
        [15, 'Magnum', 3, 1, 2],
        [16, 'Round Shader', 3, 1, 3],
        
        // Cartuchos
        [17, 'Cheyenne', 4, 1, 1],
        [18, 'Kwadron', 4, 1, 2],
        [19, 'Bishop', 4, 1, 3],
        
        // Accesorios
        [20, 'Grips', 5, 1, 1],
        [21, 'Tips', 5, 1, 2],
        [22, 'Cables', 5, 1, 3],
        [23, 'Fuentes de Poder', 5, 1, 4],
        
        // Cuidado Posterior
        [24, 'Cremas', 6, 1, 1],
        [25, 'Film Protector', 6, 1, 2],
        [26, 'Jabones', 6, 1, 3]
    ];
    
    foreach ($subcategorias as $subcategoria) {
        $stmt->execute($subcategoria);
    }
    
    echo "✅ Base de datos creada exitosamente!\n";
    echo "📊 Categorías principales: " . count($categorias_principales) . "\n";
    echo "📊 Subcategorías: " . count($subcategorias) . "\n";
    
    // Verificar estructura
    echo "\n🔍 Verificando estructura jerárquica:\n";
    $query = "SELECT c1.nombre as categoria, GROUP_CONCAT(c2.nombre, ', ') as subcategorias 
              FROM categorias c1 
              LEFT JOIN categorias c2 ON c2.parent_id = c1.id 
              WHERE c1.parent_id IS NULL 
              GROUP BY c1.id, c1.nombre 
              ORDER BY c1.orden";
    
    $result = $db->query($query);
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "• {$row['categoria']}";
        if ($row['subcategorias']) {
            echo " → " . $row['subcategorias'];
        }
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>