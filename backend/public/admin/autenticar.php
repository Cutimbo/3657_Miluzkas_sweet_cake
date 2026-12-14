<?php
require_once dirname(__DIR__, 2) . '/app/helpers/auth.php';

// Solo permitir solicitudes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Obtener las credenciales del formulario
$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

// Obtener las credenciales configuradas en .env
$adminUsuario = $_ENV['ADMIN_USER'] ?? '';
$adminPasswordHash = $_ENV['ADMIN_PASSWORD_HASH'] ?? '';

// Verificar que la configuración esté completa
if ($adminUsuario === '' || $adminPasswordHash === '') {
    header('Location: login.php?error=configuracion');
    exit;
}

// Validar usuario y contraseña
if (
    hash_equals($adminUsuario, $usuario) &&
    password_verify($password, $adminPasswordHash)
) {
    iniciarSesionAdmin();

    header('Location: dashboard.php');
    exit;
}

// Si las credenciales son incorrectas
header('Location: login.php?error=credenciales');
exit;
