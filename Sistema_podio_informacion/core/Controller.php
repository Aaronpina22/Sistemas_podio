<?php
/**
 * Clase base Controller
 * Todos los controladores heredan de esta clase
 */
class Controller {
    
    /**
     * Cargar un modelo
     * @param string $model Nombre del modelo
     * @return object Instancia del modelo
     */
    protected function model($model) {
        $modelPath = MODELS_PATH . $model . '.php';
        
        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        } else {
            die("Error: El modelo '$model' no existe en $modelPath");
        }
    }
    
    /**
     * Renderizar una vista
     * @param string $view Ruta de la vista (ej: 'home/index')
     * @param array $data Datos a pasar a la vista
     */
    protected function view($view, $data = []) {
        $viewPath = VIEWS_PATH . $view . '.php';
        
        if (file_exists($viewPath)) {
            // Extraer datos para que estén disponibles en la vista
            extract($data);
            
            require_once $viewPath;
        } else {
            die("Error: La vista '$view' no existe en $viewPath");
        }
    }
    
    /**
     * Redirigir a otra URL
     * @param string $url URL relativa o absoluta
     */
    protected function redirect($url) {
        // Si la URL no empieza con http, asumimos que es relativa
        if (strpos($url, 'http') !== 0) {
            $url = $this->baseUrl($url);
        }
        
        header("Location: $url");
        exit;
    }
    
    /**
     * Obtener la URL base de la aplicación
     * @param string $path Ruta adicional
     * @return string URL completa
     */
    protected function baseUrl($path = '') {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        
        // Limpiar barras duplicadas
        $scriptName = str_replace('\\', '/', $scriptName);
        $scriptName = rtrim($scriptName, '/');
        
        $baseUrl = $protocol . '://' . $host . $scriptName;
        
        if ($path) {
            $path = ltrim($path, '/');
            return $baseUrl . '/' . $path;
        }
        
        return $baseUrl;
    }
    
    /**
     * Enviar respuesta JSON
     * @param mixed $data Datos a enviar
     * @param int $statusCode Código de estado HTTP
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Verificar si la petición es AJAX
     * @return bool
     */
    protected function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Obtener datos POST
     * @param string $key Clave específica o null para todos
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    protected function post($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Obtener datos GET
     * @param string $key Clave específica o null para todos
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    protected function get($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        
        return $_GET[$key] ?? $default;
    }
}
?>
