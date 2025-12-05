<?php
// Archivo de compatibilidad - Redirige al controlador
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/config/autoload.php';
require_once __DIR__ . '/core/helpers.php';

$controller = new VisitorsController();
$controller->register();
?>
