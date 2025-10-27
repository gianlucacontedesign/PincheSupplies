<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../css/admin-pinche.css" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-card fade-in-up">
        <div class="login-logo">
            <h3><i class="fas fa-cog"></i> Panel Administrativo</h3>
            <p class="subtitle">🎨 Pinche Supplies</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger-pinche mb-3">
                <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label-pinche">
                    <i class="fas fa-user me-2"></i>Usuario
                </label>
                <input type="text" class="form-control form-control-pinche" id="username" name="username" 
                       placeholder="Ingresa tu usuario" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label-pinche">
                    <i class="fas fa-lock me-2"></i>Contraseña
                </label>
                <input type="password" class="form-control form-control-pinche" id="password" name="password" 
                       placeholder="Ingresa tu contraseña" required>
            </div>
            
            <button type="submit" name="login" class="btn btn-pinche-primary w-100">
                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
            </button>
        </form>
        
        <div class="mt-4 text-center">
            <div class="alert alert-info-pinche">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Credenciales de acceso:</strong><br>
                Usuario: <code>admin</code> | Contraseña: <code>pinche123</code>
            </div>
        </div>
        
        <div class="mt-3 text-center">
            <small class="text-muted">
                <i class="fas fa-shield-alt me-1"></i>
                Panel seguro y protegido
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Focus en el campo usuario
            document.getElementById('username').focus();
            
            // Animación de entrada
            document.querySelector('.login-card').style.animation = 'fadeInUp 0.6s ease-out';
        });
    </script>
</body>
</html>