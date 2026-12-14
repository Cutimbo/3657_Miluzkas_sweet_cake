<?php

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Cargar variables del archivo .env
$dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
$dotenv->safeLoad();

// Iniciar la sesión si todavía no existe
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el administrador inició sesión
function verificarSesion()
{
    return isset($_SESSION['admin_autenticado'])
        && $_SESSION['admin_autenticado'] === true;
}

// Proteger las páginas administrativas
function requerirSesion()
{
    if (!verificarSesion()) {
        header('Location: login.php');
        exit;
    }
}

// Iniciar sesión del administrador
function iniciarSesionAdmin()
{
    session_regenerate_id(true);
    $_SESSION['admin_autenticado'] = true;
}
