<?php
/**
 * Sistema Podio Información - Punto de Entrada MVC
 * 
 * Este archivo es el único punto de entrada de la aplicación.
 * Todas las peticiones pasan por aquí y son enrutadas al controlador correspondiente.
 */

// Cargar configuración
require_once 'config.php';

// Cargar clases core
require_once CORE_PATH . 'Controller.php';
require_once CORE_PATH . 'Model.php';

// Cargar Router
require_once 'Router.php';

// Crear instancia del router
$router = new Router();

// Definir rutas de la aplicación
// Formato: $router->add('ruta', 'NombreControlador', 'metodo');

// Ruta principal (home)
$router->add('', 'HomeController', 'index');
$router->add('home', 'HomeController', 'index');

// Rutas de autenticación
$router->add('auth/login', 'AuthController', 'login');
$router->add('auth/register', 'AuthController', 'register');
$router->add('auth/logout', 'AuthController', 'logout');

// Rutas de contenido (admin)
$router->add('content/update', 'ContentController', 'update');

// Ejecutar el router
$router->run();
?>
