// 🧪 Script de Prueba del Carrito
// Ejecuta estas funciones una por una en la consola del navegador (F12)

console.log("🧪 Iniciando pruebas del carrito...");

// Test 1: Verificar respuesta del API (GET)
async function testCartAPI() {
    console.log("📡 Test 1: Verificando API del carrito...");
    try {
        const response = await fetch('api/cart.php');
        const data = await response.json();
        console.log("✅ Respuesta del API:", data);
        return true;
    } catch (error) {
        console.error("❌ Error en API:", error);
        return false;
    }
}

// Test 2: Intentar agregar un producto
async function testAddProduct(productId = 1) {
    console.log(`📦 Test 2: Agregando producto ${productId}...`);
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'add',
                product_id: productId,
                quantity: 1
            })
        });
        
        const data = await response.json();
        console.log("✅ Respuesta agregar producto:", data);
        
        if (data.success) {
            console.log("🎉 ¡Producto agregado exitosamente!");
        } else {
            console.log("❌ Error:", data.error);
        }
        return data.success;
    } catch (error) {
        console.error("❌ Error agregando producto:", error);
        return false;
    }
}

// Test 3: Verificar carrito después de agregar
async function testCartAfterAdd() {
    console.log("🔍 Test 3: Verificando carrito después de agregar...");
    try {
        const response = await fetch('api/cart.php');
        const data = await response.json();
        console.log("📋 Estado del carrito:", data);
        
        if (data.summary && data.summary.items_count > 0) {
            console.log(`🛍️ Items en carrito: ${data.summary.items_count}`);
            console.log(`💰 Total: $${data.summary.total}`);
        } else {
            console.log("🛒 Carrito vacío");
        }
        return data;
    } catch (error) {
        console.error("❌ Error verificando carrito:", error);
        return null;
    }
}

// Función para ejecutar todas las pruebas
async function runAllTests() {
    console.log("🚀 Ejecutando todas las pruebas...");
    console.log("=".repeat(50));
    
    const apiTest = await testCartAPI();
    if (!apiTest) {
        console.log("❌ Fallo en test de API. Abortando pruebas.");
        return;
    }
    
    console.log("=".repeat(50));
    const addTest = await testAddProduct(1);
    
    console.log("=".repeat(50));
    await testCartAfterAdd();
    
    console.log("=".repeat(50));
    console.log("✅ Pruebas completadas!");
}

// Instrucciones de uso
console.log(`
🔧 INSTRUCCIONES DE USO:
1. Ejecuta: runAllTests()
2. O ejecuta las funciones individualmente:
   - testCartAPI()
   - testAddProduct(1)
   - testCartAfterAdd()

📝 Si hay errores, copia el mensaje completo y repórtalo.
`);

// Auto-ejecutar las pruebas
console.log("🤖 Ejecutando pruebas automáticamente en 2 segundos...");
setTimeout(runAllTests, 2000);