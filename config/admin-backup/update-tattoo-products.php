<?php
// Actualizador de categorías y productos para insumos de tatuajes
echo "<h2>🎨 Actualizando Pinche Supplies - Insumos de Tatuajes</h2>";

try {
    $pdo = new PDO("mysql:host=db;dbname=pinche_supplies;charset=utf8", "root", "pinche123");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conexión exitosa<br><br>";
    
    // Limpiar datos de ejemplo anteriores
    echo "<h3>🧹 Limpiando datos de ejemplo...</h3>";
    $pdo->exec("DELETE FROM products");
    $pdo->exec("DELETE FROM categories");
    $pdo->exec("ALTER TABLE products AUTO_INCREMENT = 1");
    $pdo->exec("ALTER TABLE categories AUTO_INCREMENT = 1");
    echo "✅ Datos anteriores eliminados<br><br>";
    
    // Insertar categorías específicas de tatuajes
    echo "<h3>📂 Creando categorías de insumos de tatuajes...</h3>";
    
    $categories = [
        [1, 'Máquinas y Equipos', 'Máquinas de tatuar, fuentes, cables y accesorios'],
        [2, 'Tintas y Pigmentos', 'Tintas profesionales de todas las marcas y colores'],
        [3, 'Agujas', 'Agujas estériles para liner, shader y magnum'],
        [4, 'Cartuchos', 'Cartuchos de agujas desechables y compatibles'],
        [5, 'Grips y Tubos', 'Empuñaduras, tubos de acero y disposables'],
        [6, 'Cuidado y Cicatrización', 'Cremas, vaselinas, films y productos de cuidado'],
        [7, 'Desinfección', 'Productos de limpieza, desinfectantes y esterilización'],
        [8, 'Accesorios', 'Bases, lámparas, stencils y otros accesorios'],
        [9, 'Mobiliario', 'Camillas, sillas, mesas y mobiliario de estudio']
    ];
    
    foreach ($categories as $cat) {
        $stmt = $pdo->prepare("INSERT INTO categories (id, name, description) VALUES (?, ?, ?)");
        $stmt->execute($cat);
        echo "✅ Categoría: {$cat[1]}<br>";
    }
    
    // Insertar productos específicos de tatuajes
    echo "<br><h3>🎨 Agregando productos de tatuajes...</h3>";
    
    $products = [
        // Máquinas y Equipos
        ['Máquina Rotativa Bishop V6', 'Máquina rotativa profesional Bishop Wand V6, ideal para líneas y sombras', 450.00, 1, 'images/bishop-v6.jpg', 5, 1],
        ['Fuente Critical CX-2', 'Fuente de poder digital Critical CX-2 con pantalla LCD', 180.00, 1, 'images/critical-cx2.jpg', 12, 1],
        ['Cable RCA Premium', 'Cable RCA de alta calidad para máquinas rotativas', 25.00, 1, 'images/cable-rca.jpg', 25, 0],
        
        // Tintas y Pigmentos
        ['Tinta Eternal Black 30ml', 'Tinta negra Eternal Ink de 30ml, la más oscura del mercado', 18.50, 2, 'images/eternal-black.jpg', 30, 1],
        ['Set Tintas World Famous 12 colores', 'Set completo de 12 tintas World Famous de 30ml cada una', 85.00, 2, 'images/worldfamous-set.jpg', 15, 1],
        ['Tinta Skin Candy Red 30ml', 'Tinta roja vibrante Skin Candy de larga duración', 20.00, 2, 'images/skincandy-red.jpg', 20, 0],
        
        // Agujas
        ['Agujas Cheyenne 5RL Caja x50', 'Agujas Cheyenne 5 Round Liner, caja de 50 unidades estériles', 45.00, 3, 'images/cheyenne-5rl.jpg', 40, 1],
        ['Agujas 7M1 Caja x50', 'Agujas Magnum 7M1 para rellenos y sombras suaves', 42.00, 3, 'images/aguja-7m1.jpg', 35, 0],
        ['Agujas 3RL Caja x50', 'Agujas 3 Round Liner para líneas finas y detalles', 38.00, 3, 'images/aguja-3rl.jpg', 45, 0],
        
        // Cartuchos
        ['Cartuchos Cheyenne Safety 5RL', 'Cartuchos Safety Cheyenne 5RL, caja de 20 unidades', 35.00, 4, 'images/cartucho-5rl.jpg', 50, 1],
        ['Cartuchos Revolution 7M1', 'Cartuchos Revolution 7M1 para rellenos, compatible con máquinas pen', 32.00, 4, 'images/cartucho-7m1.jpg', 40, 0],
        
        // Grips y Tubos
        ['Grip Disposable x100', 'Grips desechables transparentes, caja de 100 unidades', 28.00, 5, 'images/grip-disposable.jpg', 25, 0],
        ['Tubo Acero 5RT', 'Tubo de acero inoxidable 5 Round Tight, autoclavable', 15.00, 5, 'images/tubo-5rt.jpg', 30, 0],
        
        // Cuidado y Cicatrización
        ['Vaselina Tattoo Goo 75g', 'Vaselina especializada para tatuajes durante el proceso', 12.50, 6, 'images/tattoo-goo.jpg', 60, 1],
        ['Crema Cicatrizante Bepanthen', 'Crema Bepanthen para cicatrización de tatuajes', 8.50, 6, 'images/bepanthen.jpg', 80, 1],
        ['Film Protector Rollo 15cm', 'Film transparente protector para tatuajes recién hechos', 22.00, 6, 'images/film-protector.jpg', 35, 0],
        
        // Desinfección
        ['Green Soap Concentrado 500ml', 'Jabón concentrado Green Soap para limpieza durante el tatuaje', 16.00, 7, 'images/green-soap.jpg', 40, 1],
        ['Alcohol Isopropílico 70% 1L', 'Alcohol isopropílico 70% para desinfección de superficies', 8.00, 7, 'images/alcohol.jpg', 50, 0],
        
        // Accesorios
        ['Lámpara LED Brazo Articulado', 'Lámpara LED profesional con brazo articulado para estudio', 120.00, 8, 'images/lampara-led.jpg', 8, 1],
        ['Stencil Spirit Master', 'Papel transfer Spirit Master para stencils, caja de 100 hojas', 25.00, 8, 'images/stencil-spirit.jpg', 20, 0],
        ['Tinta Stencil Momma\'s Purple', 'Tinta para stencils Momma\'s marca Purple, 240ml', 18.00, 8, 'images/mommas-purple.jpg', 25, 0],
        
        // Mobiliario
        ['Camilla Tattoo Hidráulica', 'Camilla hidráulica profesional para tatuajes, regulable en altura', 380.00, 9, 'images/camilla-hidraulica.jpg', 3, 1],
        ['Silla Giratoria Tattoo', 'Silla giratoria con respaldo para tatuador, regulable', 150.00, 9, 'images/silla-tattoo.jpg', 8, 0]
    ];
    
    foreach ($products as $product) {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category_id, image_url, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($product);
        echo "✅ Producto: {$product[0]}<br>";
    }
    
    echo "<br><h3>🎉 ¡Actualización completada!</h3>";
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<strong>✅ Tienda de insumos de tatuajes configurada</strong><br>";
    echo "• Categorías: 9 específicas de tatuajes<br>";
    echo "• Productos: " . count($products) . " insumos profesionales<br>";
    echo "• Precios en USD configurados<br>";
    echo "</div>";
    
    echo "<div style='text-align: center; margin: 30px 0;'>";
    echo "<a href='../admin/' style='background: #dc2626; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px;'>🛠️ Gestionar Productos</a>";
    echo " <a href='../' style='background: #1a1a1a; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;'>🎨 Ver Tienda</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>

<style>
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f8f9fa;
}
h2, h3 {
    color: #343a40;
    margin-bottom: 20px;
}
h2 {
    text-align: center;
    margin-bottom: 30px;
}
</style>