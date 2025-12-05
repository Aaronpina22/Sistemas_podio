<?php
// Configuración central de la aplicación

// Rutas base
define('BASE_PATH', __DIR__);
define('CONTROLLERS_PATH', BASE_PATH . '/controllers/');
define('MODELS_PATH', BASE_PATH . '/models/');
define('VIEWS_PATH', BASE_PATH . '/views/');
define('CORE_PATH', BASE_PATH . '/core/');

// Archivos de datos
define('USERS_FILE', BASE_PATH . '/usuarios.json');
define('CONTENT_FILE', BASE_PATH . '/contenido.json');

// Configuración de base de datos PostgreSQL (si se necesita en el futuro)
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'informacion');
define('DB_USER', 'postgres');
define('DB_PASS', '150405');

// Configuración de sesiones
define('SESSION_NAME', 'sistema_podio_session');

// Configuración de la aplicación
define('APP_NAME', 'Sistema Institucional');
define('APP_VERSION', '2.0.0');

// Modo de desarrollo (cambiar a false en producción)
define('DEBUG_MODE', true);

// Configurar reporte de errores según el modo
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Zona horaria
date_default_timezone_set('America/Caracas');
?>
