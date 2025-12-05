<?php
/**
 * Controller - Clase base para todos los controladores
 */
class Controller {
  
  /**
   * Carga un modelo
   * @param string $model Nombre del modelo
   * @return object Instancia del modelo
   */
  protected function loadModel($model) {
    $modelPath = __DIR__ . '/../models/' . $model . '.php';
    
    if (file_exists($modelPath)) {
      require_once $modelPath;
      return new $model();
    }
    
    die("Modelo {$model} no encontrado.");
  }
  
  /**
   * Carga una vista
   * @param string $view Ruta de la vista (ej: 'visitors/register')
   * @param array $data Datos a pasar a la vista
   */
  protected function loadView($view, $data = []) {
    // Extraer datos para que estén disponibles en la vista
    extract($data);
    
    $viewPath = __DIR__ . '/../views/' . $view . '.php';
    
    if (file_exists($viewPath)) {
      require $viewPath;
    } else {
      die("Vista {$view} no encontrada.");
    }
  }
  
  /**
   * Redirige a una URL
   * @param string $url URL de destino
   */
  protected function redirect($url) {
    header("Location: " . $url);
    exit;
  }
  
  /**
   * Genera una URL base
   * @param string $path Ruta relativa
   * @return string URL completa
   */
  protected function baseUrl($path = '') {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $baseDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    
    return $protocol . '://' . $host . $baseDir . '/' . ltrim($path, '/');
  }
  
  /**
   * Verifica si el usuario está autenticado
   * @return bool
   */
  protected function isAuthenticated() {
    return isset($_SESSION['usuario_id']);
  }
  
  /**
   * Requiere autenticación - Redirige al login si no está autenticado
   */
  protected function requireAuth() {
    if (!$this->isAuthenticated()) {
      $this->redirect('index.php?route=auth/login');
    }
  }
  
  /**
   * Obtiene el ID del usuario actual
   * @return int|null
   */
  protected function getUserId() {
    return $_SESSION['usuario_id'] ?? null;
  }
  
  /**
   * Obtiene el nombre del usuario actual
   * @return string|null
   */
  protected function getUsername() {
    return $_SESSION['usuario'] ?? null;
  }
  
  /**
   * Obtiene el rol del usuario actual
   * @return int|null
   */
  protected function getUserRole() {
    return $_SESSION['rol_id'] ?? null;
  }
  
  /**
   * Verifica si el usuario es admin
   * @return bool
   */
  protected function isAdmin() {
    return isset($_SESSION['rol_id']) && $_SESSION['rol_id'] == 1;
  }
}
?>
