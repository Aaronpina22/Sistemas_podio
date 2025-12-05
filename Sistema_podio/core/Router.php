<?php
/**
 * Router - Maneja el enrutamiento de la aplicación
 */
class Router {
  private $controller = 'AuthController';
  private $action = 'login';
  private $params = [];
  
  /**
   * Despacha la petición al controlador y acción correspondiente
   */
  public function dispatch() {
    // Obtener la ruta desde GET
    $route = $_GET['route'] ?? '';
    
    // Si no hay ruta, usar valores por defecto
    if (empty($route)) {
      // Si está autenticado, ir a registro de visitantes
      if (isset($_SESSION['usuario_id'])) {
        $this->controller = 'VisitorsController';
        $this->action = 'register';
      }
    } else {
      // Parsear la ruta
      $this->parseRoute($route);
    }
    
    // Cargar el controlador
    $this->loadController();
  }
  
  /**
   * Parsea la ruta en formato controller/action/params
   * @param string $route Ruta a parsear
   */
  private function parseRoute($route) {
    $parts = explode('/', trim($route, '/'));
    
    // Primer parte: controlador
    if (isset($parts[0]) && !empty($parts[0])) {
      $controllerName = ucfirst($parts[0]) . 'Controller';
      $this->controller = $controllerName;
    }
    
    // Segunda parte: acción
    if (isset($parts[1]) && !empty($parts[1])) {
      // Eliminar puntos finales o caracteres no válidos
      $this->action = trim($parts[1], '.');
    }
    
    // Resto: parámetros
    if (count($parts) > 2) {
      $this->params = array_slice($parts, 2);
    }
  }
  
  /**
   * Carga y ejecuta el controlador
   */
  private function loadController() {
    $controllerPath = __DIR__ . '/../controllers/' . $this->controller . '.php';
    
    if (!file_exists($controllerPath)) {
      die("Controlador {$this->controller} no encontrado.");
    }
    
    require_once $controllerPath;
    
    if (!class_exists($this->controller)) {
      die("Clase {$this->controller} no existe.");
    }
    
    $controller = new $this->controller();
    
    if (!method_exists($controller, $this->action)) {
      die("Acción {$this->action} no existe en {$this->controller}.");
    }
    
    // Ejecutar la acción con los parámetros
    call_user_func_array([$controller, $this->action], $this->params);
  }
}
?>
