<?php
require_once 'includes/auth-simple.php';

// Cerrar sesión
logout();

// Redirigir al login
header('Location: login-simple.php');
exit;
?>