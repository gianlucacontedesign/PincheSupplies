<?php
/**
 * AUTENTICACIÓN SIMPLE - PANEL ADMIN NUEVO
 * Sin dependencias de base de datos - Funciona inmediatamente
 */

session_start();

// Credenciales por defecto
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'password');

/**
 * Verificar si el usuario está autenticado
 */
function isAuthenticated() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Iniciar sesión
 */
function login($username, $password) {
    if ($username === ADMIN_USER && $password === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $_SESSION['admin_login_time'] = time();
        return true;
    }
    return false;
}

/**
 * Cerrar sesión
 */
function logout() {
    session_destroy();
    session_start();
}

/**
 * Requerir autenticación (redirigir si no está logueado)
 */
function requireAuth() {
    if (!isAuthenticated()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Obtener información del usuario actual
 */
function getCurrentUser() {
    if (isAuthenticated()) {
        return [
            'username' => $_SESSION['admin_user'] ?? 'admin',
            'login_time' => $_SESSION['admin_login_time'] ?? time()
        ];
    }
    return null;
}
?>