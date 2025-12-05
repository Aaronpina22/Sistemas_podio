<?php
/**
 * Archivo de configuración central
 */

// Configuración de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'podio2');
define('DB_USER', 'postgres');
define('DB_PASS', '150405');

// Configuración de la aplicación
define('BASE_URL', 'http://localhost/Sistema_podio/');
define('APP_NAME', 'Sistema Podio');

// Zona horaria
date_default_timezone_set('America/Caracas');

// Modo de desarrollo (cambiar a false en producción)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
} else {
  error_reporting(0);
  ini_set('display_errors', 0);
}
?>
