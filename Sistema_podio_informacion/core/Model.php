<?php
/**
 * Clase base Model
 * Todos los modelos heredan de esta clase
 */
class Model {
    
    protected $db;
    
    /**
     * Constructor - inicializa conexión a BD si es necesario
     */
    public function __construct() {
        // Conexión a PostgreSQL (opcional, para uso futuro)
        // $this->db = $this->connect();
    }
    
    /**
     * Conectar a PostgreSQL
     * @return resource|false
     */
    protected function connect() {
        $conn = pg_connect(
            "host=" . DB_HOST . 
            " port=" . DB_PORT . 
            " dbname=" . DB_NAME . 
            " user=" . DB_USER . 
            " password=" . DB_PASS
        );
        
        if (!$conn) {
            die("❌ Error de conexión a la base de datos");
        }
        
        return $conn;
    }
    
    /**
     * Leer archivo JSON
     * @param string $filePath Ruta del archivo
     * @return array|null
     */
    protected function readJson($filePath) {
        if (!file_exists($filePath)) {
            return null;
        }
        
        $content = file_get_contents($filePath);
        return json_decode($content, true);
    }
    
    /**
     * Escribir archivo JSON
     * @param string $filePath Ruta del archivo
     * @param array $data Datos a guardar
     * @return bool
     */
    protected function writeJson($filePath, $data) {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($filePath, $json) !== false;
    }
    
    /**
     * Validar datos requeridos
     * @param array $data Datos a validar
     * @param array $required Campos requeridos
     * @return array Array con errores (vacío si todo está bien)
     */
    protected function validate($data, $required) {
        $errors = [];
        
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                $errors[] = "El campo '$field' es requerido";
            }
        }
        
        return $errors;
    }
    
    /**
     * Sanitizar string
     * @param string $str String a sanitizar
     * @return string
     */
    protected function sanitize($str) {
        return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
    }
}
?>
