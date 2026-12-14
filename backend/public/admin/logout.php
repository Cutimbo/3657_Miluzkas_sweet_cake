<?php
require_once dirname(__DIR__, 2) . '/app/helpers/auth.php';

// Eliminar todas las variables de sesión
$_SESSION = [];

// Eliminar la cookie de sesión
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destruir la sesión
session_destroy();

// Regresar al inicio de sesión
header('Location: login.php');
exit;
