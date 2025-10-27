<?php
session_start();

// Si ya está logueado, redirigir al inicio
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';

if ($_POST) {
    $nombre = cleanInput($_POST['nombre'] ?? '');
    $apellido = cleanInput($_POST['apellido'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $telefono = cleanInput($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validaciones
    if (empty($nombre) || empty($apellido) || empty($email) || empty($password)) {
        $error = 'Por favor completa todos los campos obligatorios';
    } elseif (!validateEmail($email)) {
        $error = 'Email inválido';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } elseif ($password !== $confirm_password) {
        $error = 'Las contraseñas no coinciden';
    } else {
        // Verificar si el email ya existe
        $query = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        
        if ($stmt->fetch()) {
            $error = 'Este email ya está registrado';
        } else {
            // Registrar usuario
            $hashed_password = hashPassword($password);
            $query = "INSERT INTO usuarios (nombre, apellido, email, telefono, password, rol, activo, email_verificado) 
                      VALUES (?, ?, ?, ?, ?, 'cliente', 1, 1)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$nombre, $apellido, $email, $telefono, $hashed_password])) {
                $success = '¡Registro exitoso! Ya puedes iniciar sesión.';
                
                // Opcionalmente auto-login
                $user_id = $db->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $nombre;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'cliente';
                
                // Redirigir después de 2 segundos
                header("refresh:2;url=index.php");
            } else {
                $error = 'Error al crear la cuenta. Inténtalo de nuevo.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Pinche Supplies</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One:wght@400&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Rosa Monkey -->
    <link rel="stylesheet" href="css/main-rosamonkey.css">
    
    <style>
        .register-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #ff8c94, #ff6b7a, #e85a71, #d63384);
            position: relative;
            overflow: hidden;
            padding: 2rem 0;
        }
        
        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            background-size: 100px 100px;
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .register-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }
        
        .register-header {
            background: linear-gradient(45deg, #ff6b7a, #d63384);
            color: white;
            padding: 2rem;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }
        
        .register-header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 2.2rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .register-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
        
        .form-control {
            border: 2px solid rgba(255, 105, 122, 0.3);
            border-radius: 15px;
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #ff6b7a;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 122, 0.25);
            background: white;
        }
        
        .btn-register {
            background: linear-gradient(45deg, #ff6b7a, #e85a71);
            border: none;
            border-radius: 15px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-register:hover {
            background: linear-gradient(45deg, #e85a71, #d63384);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(214, 51, 132, 0.3);
            color: white;
        }
        
        .alert {
            border-radius: 15px;
            border: none;
        }
        
        .login-link {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 0 0 20px 20px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .login-link a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .login-link a:hover {
            color: #fff;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }
        
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            z-index: 2;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            color: #fff;
            transform: translateX(-5px);
        }
        
        .form-row {
            display: flex;
            gap: 1rem;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
        
        .required {
            color: #ff6b7a;
        }
    </style>
</head>
<body>
    <div class="register-container d-flex align-items-center justify-content-center">
        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Volver al inicio
        </a>
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="register-card">
                        <div class="register-header">
                            <h1><i class="fas fa-tools"></i> PINCHE SUPPLIES</h1>
                            <p>Crea tu cuenta gratis</p>
                        </div>
                        
                        <div class="p-4">
                            <?php if ($error): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($success): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                                    <br><small>Redirigiendo al inicio...</small>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre" class="form-label fw-bold">
                                            <i class="fas fa-user text-primary"></i> Nombre <span class="required">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" 
                                               placeholder="Tu nombre" required 
                                               value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="apellido" class="form-label fw-bold">
                                            <i class="fas fa-user text-primary"></i> Apellido <span class="required">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="apellido" name="apellido" 
                                               placeholder="Tu apellido" required 
                                               value="<?php echo htmlspecialchars($_POST['apellido'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">
                                        <i class="fas fa-envelope text-primary"></i> Email <span class="required">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="tu@email.com" required 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="telefono" class="form-label fw-bold">
                                        <i class="fas fa-phone text-primary"></i> Teléfono
                                    </label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" 
                                           placeholder="+54 11 1234-5678" 
                                           value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label fw-bold">
                                            <i class="fas fa-lock text-primary"></i> Contraseña <span class="required">*</span>
                                        </label>
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Mínimo 6 caracteres" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-4">
                                        <label for="confirm_password" class="form-label fw-bold">
                                            <i class="fas fa-lock text-primary"></i> Confirmar <span class="required">*</span>
                                        </label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                               placeholder="Repite tu contraseña" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Al registrarte aceptas nuestros términos y condiciones.
                                    </small>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-register">
                                        <i class="fas fa-user-plus"></i> Crear Cuenta
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="login-link">
                            ¿Ya tienes cuenta? 
                            <a href="login.php">
                                <i class="fas fa-sign-in-alt"></i> Inicia sesión aquí
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>