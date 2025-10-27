<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();

echo "<h1>Debug del Menú Jerárquico</h1>";
echo "<hr>";

// 1. Verificar conexión a base de datos
echo "<h2>1. Conexión a Base de Datos</h2>";
if ($db) {
    echo "✅ Conexión a base de datos: EXITOSA<br>";
    echo "Tipo de conexión: " . get_class($db) . "<br>";
} else {
    echo "❌ Conexión a base de datos: FALLIDA<br>";
}
echo "<hr>";

// 2. Verificar función getCategorias
echo "<h2>2. Función getCategorias()</h2>";
$categorias = getCategorias($db);
echo "Total de categorías obtenidas: " . count($categorias) . "<br>";
if (!empty($categorias)) {
    echo "✅ Categorías encontradas:<br>";
    foreach ($categorias as $categoria) {
        $parent_text = $categoria['parent_id'] ? " (hijo de {$categoria['parent_id']})" : " (categoría principal)";
        echo "- ID: {$categoria['id']}, Nombre: {$categoria['nombre']}{$parent_text}<br>";
    }
} else {
    echo "❌ No se encontraron categorías<br>";
}
echo "<hr>";

// 3. Verificar función organizarCategoriasEnArbol
echo "<h2>3. Función organizarCategoriasEnArbol()</h2>";
if (!empty($categorias)) {
    $arbol = organizarCategoriasEnArbol($categorias);
    echo "Categorías organizadas en árbol: " . count($arbol) . "<br>";
    foreach ($arbol as $categoria) {
        echo "- <strong>{$categoria['nombre']}</strong>";
        if (!empty($categoria['subcategorias'])) {
            echo " → " . count($categoria['subcategorias']) . " subcategorías: ";
            $subcats = array_map(function($sub) { return $sub['nombre']; }, $categoria['subcategorias']);
            echo implode(', ', $subcats);
        }
        echo "<br>";
    }
} else {
    echo "❌ No hay categorías para organizar<br>";
}
echo "<hr>";

// 4. Verificar función generateCategoriesMenu
echo "<h2>4. Función generateCategoriesMenu()</h2>";
$menu_html = generateCategoriesMenu($db);
if (!empty($menu_html)) {
    echo "✅ HTML del menú generado (longitud: " . strlen($menu_html) . " caracteres)<br>";
    echo "<h3>Vista previa del HTML:</h3>";
    echo "<pre>" . htmlspecialchars($menu_html) . "</pre>";
    
    echo "<h3>Renderizado visual:</h3>";
    echo '<div style="border: 1px solid #ccc; padding: 10px; background: #f9f9f9;">';
    echo $menu_html;
    echo '</div>';
} else {
    echo "❌ No se generó HTML para el menú<br>";
}
echo "<hr>";

// 5. Verificar tabla categorias en la base de datos
echo "<h2>5. Verificación directa de la tabla 'categorias'</h2>";
try {
    $query = "SELECT COUNT(*) as total FROM categorias";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total de registros en tabla 'categorias': " . $result['total'] . "<br>";
    
    $query2 = "SELECT COUNT(*) as activos FROM categorias WHERE activo = 1";
    $stmt2 = $db->prepare($query2);
    $stmt2->execute();
    $result2 = $stmt2->fetch(PDO::FETCH_ASSOC);
    echo "Categorías activas: " . $result2['activos'] . "<br>";
    
    if ($result2['activos'] > 0) {
        echo "<br><strong>Listado completo de categorías activas:</strong><br>";
        $query3 = "SELECT id, nombre, parent_id, activo FROM categorias WHERE activo = 1 ORDER BY COALESCE(parent_id, id), nombre";
        $stmt3 = $db->prepare($query3);
        $stmt3->execute();
        $todas = $stmt3->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($todas as $cat) {
            $tipo = $cat['parent_id'] ? 'Subcategoría' : 'Categoría Principal';
            $parent_info = $cat['parent_id'] ? " (Padre: {$cat['parent_id']})" : "";
            echo "- {$tipo}: {$cat['nombre']} (ID: {$cat['id']}){$parent_info}<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error consultando la tabla: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<p><strong>Debug completado.</strong> Si ves este mensaje, las funciones están disponibles.</p>";
?>