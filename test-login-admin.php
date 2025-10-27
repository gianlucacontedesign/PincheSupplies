<?php
session_start();
require_once 'admin/includes/auth.php';

$status = '';
$error = '';

// Test de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $auth = new AdminAuth();
    $result = $auth->login($usuario, $password);
    
    if ($result['success']) {
        $status = 'success';
    } else {
        $error = $result['message'];
    }
}

// Test de verificación de login
$auth = new AdminAuth();
$isLoggedIn = $auth->isLoggedIn();
$currentUser = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login Admin - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .test-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-bottom: 30px;
        }
        .test-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
        .status-card {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .status-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .status-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .status-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
        .test-credentials {
            background: #1a1a1a;
            color: #00ff00;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="test-header">
        <div class="container">
            <h1><i class="fas fa-shield-alt"></i> Test Login Admin</h1>
            <p>Verificación del sistema de autenticación del panel administrativo</p>
        </div>
    </div>

    <div class="container">
        <!-- Estado actual de sesión -->
        <div class="test-section">
            <h4><i class="fas fa-info-circle"></i> Estado Actual de la Sesión</h4>
            <?php if ($isLoggedIn): ?>
                <div class="status-card status-success">
                    <h5>✅ Usuario logueado correctamente</h5>
                    <ul class="mb-0">
                        <li><strong>ID:</strong> <?= htmlspecialchars($currentUser['id']) ?></li>
                        <li><strong>Usuario:</strong> <?= htmlspecialchars($currentUser['usuario']) ?></li>
                        <li><strong>Nombre:</strong> <?= htmlspecialchars($currentUser['nombre']) ?></li>
                        <li><strong>Email:</strong> <?= htmlspecialchars($currentUser['email']) ?></li>
                    </ul>
                    <div class="mt-3">
                        <a href="admin/index.php" class="btn btn-success me-2">
                            <i class="fas fa-tachometer-alt"></i> Ir al Panel Admin
                        </a>
                        <a href="admin/logout.php" class="btn btn-outline-danger">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="status-card status-info">
                    <h5>ℹ️ No hay sesión activa</h5>
                    <p class="mb-0">Necesitas iniciar sesión para acceder al panel administrativo</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Credenciales de prueba -->
        <div class="test-section">
            <h4><i class="fas fa-key"></i> Credenciales de Prueba</h4>
            <div class="test-credentials">
                <strong>Usuario:</strong> admin<br>
                <strong>Contraseña:</strong> password<br>
                <em>Estas son las credenciales por defecto creadas por el script de setup</em>
            </div>
        </div>

        <!-- Formulario de prueba -->
        <div class="test-section">
            <h4><i class="fas fa-sign-in-alt"></i> Test de Login</h4>
            
            <?php if ($status === 'success'): ?>
                <div class="status-card status-success">
                    <h5>✅ Login exitoso</h5>
                    <p class="mb-0">Las credenciales son correctas y la sesión se ha iniciado</p>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="status-card status-error">
                    <h5>❌ Error de login</h5>
                    <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" class="form-control" id="usuario" name="usuario" 
                           value="<?= htmlspecialchars($_POST['usuario'] ?? 'admin') ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           value="<?= htmlspecialchars($_POST['password'] ?? 'password') ?>" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Probar Login
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="fillCredentials()">
                        <i class="fas fa-magic"></i> Rellenar Credenciales
                    </button>
                </div>
            </form>
        </div>

        <!-- Links de navegación -->
        <div class="test-section">
            <h4><i class="fas fa-link"></i> Enlaces de Navegación</h4>
            <div class="d-flex gap-2 flex-wrap">
                <a href="admin/login.php" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Login Oficial
                </a>
                <a href="admin/index.php" class="btn btn-success">
                    <i class="fas fa-tachometer-alt"></i> Panel Admin
                </a>
                <a href="test-menu-desplegable.php" class="btn btn-info">
                    <i class="fas fa-bars"></i> Test Menú
                </a>
                <a href="demo-productos-mejorados.php" class="btn btn-warning">
                    <i class="fas fa-eye"></i> Demo Productos
                </a>
                <a href="index.php" class="btn btn-outline-primary">
                    <i class="fas fa-home"></i> Inicio
                </a>
            </div>
        </div>

        <!-- Información de debug -->
        <div class="test-section">
            <h4><i class="fas fa-bug"></i> Información de Debug</h4>
            <div class="row">
                <div class="col-md-6">
                    <h6>Base de Datos:</h6>
                    <?php
                    try {
                        $db = getDB();
                        $stmt = $db->prepare("SELECT COUNT(*) as total FROM usuarios_admin WHERE activo = 1");
                        $stmt->execute();
                        $result = $stmt->fetch();
                        echo "<p class='text-success'>✅ Conexión exitosa</p>";
                        echo "<p>👥 Usuarios admin activos: " . $result['total'] . "</p>";
                        
                        $stmt2 = $db->prepare("SELECT usuario, nombre_completo FROM usuarios_admin WHERE activo = 1");
                        $stmt2->execute();
                        $users = $stmt2->fetchAll();
                        echo "<p>📋 Usuarios disponibles:</p><ul>";
                        foreach ($users as $user) {
                            echo "<li>" . htmlspecialchars($user['usuario']) . " (" . htmlspecialchars($user['nombre_completo']) . ")</li>";
                        }
                        echo "</ul>";
                        
                    } catch (Exception $e) {
                        echo "<p class='text-danger'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                    ?>
                </div>
                <div class="col-md-6">
                    <h6>Sesión PHP:</h6>
                    <p><strong>Session ID:</strong> <?= session_id() ?></p>
                    <p><strong>Session Status:</strong> <?= session_status() === PHP_SESSION_ACTIVE ? 'Activa' : 'Inactiva' ?></p>
                    <p><strong>Variables de sesión admin:</strong></p>
                    <ul>
                        <?php
                        $admin_vars = ['admin_id', 'admin_usuario', 'admin_nombre', 'admin_email', 'admin_logged', 'login_time'];
                        foreach ($admin_vars as $var) {
                            $value = $_SESSION[$var] ?? 'No definida';
                            echo "<li><strong>$var:</strong> " . htmlspecialchars($value) . "</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function fillCredentials() {
            document.getElementById('usuario').value = 'admin';
            document.getElementById('password').value = 'password';
        }
    </script>
</body>
</html>
