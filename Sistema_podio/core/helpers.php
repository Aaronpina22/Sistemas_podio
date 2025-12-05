<?php
/**
 * Funciones helper globales
 */

/**
 * Genera una URL base
 * @param string $path Ruta relativa
 * @return string URL completa
 */
function baseUrl($path = '') {
  $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'];
  $baseDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  
  return $protocol . '://' . $host . $baseDir . '/' . ltrim($path, '/');
}

/**
 * Redirige a una URL
 * @param string $url URL de destino
 */
function redirect($url) {
  header("Location: " . $url);
  exit;
}

/**
 * Verifica si el usuario está autenticado
 * @return bool
 */
function isAuthenticated() {
  return isset($_SESSION['usuario_id']);
}

/**
 * Obtiene el ID del usuario actual
 * @return int|null
 */
function getUserId() {
  return $_SESSION['usuario_id'] ?? null;
}

/**
 * Obtiene el nombre del usuario actual
 * @return string|null
 */
function getUsername() {
  return $_SESSION['usuario'] ?? null;
}

/**
 * Obtiene el rol del usuario actual
 * @return int|null
 */
function getUserRole() {
  return $_SESSION['rol_id'] ?? null;
}

/**
 * Verifica si el usuario es admin
 * @return bool
 */
function isAdmin() {
  return isset($_SESSION['rol_id']) && $_SESSION['rol_id'] == 1;
}
?>
