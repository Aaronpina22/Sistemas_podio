<?php
/**
 * Router - Sistema de enrutamiento de la aplicación
 */
class Router {
    
    private $routes = [];
    private $defaultController = 'HomeController';
    private $defaultMethod = 'index';
    
    /**
     * Agregar una ruta
     * @param string $route Ruta (ej: 'auth/login')
     * @param string $controller Nombre del controlador
     * @param string $method Método del controlador
     */
    public function add($route, $controller, $method = 'index') {
        $this->routes[$route] = [
            'controller' => $controller,
            'method' => $method
        ];
    }
    
    /**
     * Ejecutar el router
     */
    public function run() {
        // Obtener la ruta de la URL
        $route = $this->getRoute();
        
        // Buscar la ruta en las rutas definidas
        if (isset($this->routes[$route])) {
            $controller = $this->routes[$route]['controller'];
            $method = $this->routes[$route]['method'];
        } else {
            // Intentar parsear la ruta automáticamente
            $parts = explode('/', trim($route, '/'));
            
            if (count($parts) >= 1 && !empty($parts[0])) {
                $controller = ucfirst($parts[0]) . 'Controller';
                $method = isset($parts[1]) && !empty($parts[1]) ? $parts[1] : $this->defaultMethod;
            } else {
                // Usar controlador por defecto
                $controller = $this->defaultController;
                $method = $this->defaultMethod;
            }
        }
        
        // Cargar y ejecutar el controlador
        $this->dispatch($controller, $method);
    }
    
    /**
     * Obtener la ruta de la URL
     * @return string
     */
    private function getRoute() {
        // Obtener de parámetro GET 'route'
        if (isset($_GET['route'])) {
            return trim($_GET['route'], '/');
        }
        
        // O intentar obtener de PATH_INFO
        if (isset($_SERVER['PATH_INFO'])) {
            return trim($_SERVER['PATH_INFO'], '/');
        }
        
        // Ruta por defecto (home)
        return '';
    }
    
    /**
     * Despachar el controlador y método
     * @param string $controllerName Nombre del controlador
     * @param string $method Método a ejecutar
     */
    private function dispatch($controllerName, $method) {
        $controllerPath = CONTROLLERS_PATH . $controllerName . '.php';
        
        // Verificar que existe el controlador
        if (!file_exists($controllerPath)) {
            $this->error404("Controlador '$controllerName' no encontrado");
            return;
        }
        
        // Cargar el controlador
        require_once $controllerPath;
        
        // Verificar que la clase existe
        if (!class_exists($controllerName)) {
            $this->error404("Clase '$controllerName' no encontrada");
            return;
        }
        
        // Instanciar el controlador
        $controller = new $controllerName();
        
        // Verificar que el método existe
        if (!method_exists($controller, $method)) {
            $this->error404("Método '$method' no encontrado en '$controllerName'");
            return;
        }
        
        // Ejecutar el método
        $controller->$method();
    }
    
    /**
     * Mostrar error 404
     * @param string $message Mensaje de error
     */
    private function error404($message = 'Página no encontrada') {
        http_response_code(404);
        echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>404 - Página no encontrada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .error-container {
            text-align: center;
            padding: 2rem;
        }
        h1 {
            font-size: 6rem;
            margin: 0;
        }
        p {
            font-size: 1.5rem;
            margin: 1rem 0;
        }
        a {
            color: white;
            text-decoration: none;
            border: 2px solid white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            display: inline-block;
            margin-top: 1rem;
            transition: all 0.3s;
        }
        a:hover {
            background: white;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class='error-container'>
        <h1>404</h1>
        <p>$message</p>
        <a href='" . $this->getBaseUrl() . "'>Volver al inicio</a>
    </div>
</body>
</html>";
        exit;
    }
    
    /**
     * Obtener URL base
     * @return string
     */
    private function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        $scriptName = str_replace('\\', '/', $scriptName);
        $scriptName = rtrim($scriptName, '/');
        
        return $protocol . '://' . $host . $scriptName;
    }
}
?>
