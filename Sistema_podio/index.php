<?php
/**
 * index.php - Punto de entrada principal de la aplicación MVC
 */

// Configurar sesión ANTES de iniciarla
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

// Iniciar sesión
session_start();

// Cargar configuración
require_once __DIR__ . '/app/config/config.php';

// Cargar autoload
require_once __DIR__ . '/app/config/autoload.php';

// Cargar helpers
require_once __DIR__ . '/core/helpers.php';

// Inicializar y despachar el router
$router = new Router();
$router->dispatch();
?>
