<?php
require_once CORE_PATH . 'Model.php';

/**
 * Modelo Session - Gestión de sesiones de usuario
 */
class Session extends Model {
    
    /**
     * Iniciar sesión PHP
     */
    public function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }
    }
    
    /**
     * Establecer un valor en la sesión
     * @param string $key Clave
     * @param mixed $value Valor
     */
    public function set($key, $value) {
        $this->start();
        $_SESSION[$key] = $value;
    }
    
    /**
     * Obtener un valor de la sesión
     * @param string $key Clave
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    public function get($key, $default = null) {
        $this->start();
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Verificar si existe una clave en la sesión
     * @param string $key Clave
     * @return bool
     */
    public function has($key) {
        $this->start();
        return isset($_SESSION[$key]);
    }
    
    /**
     * Eliminar una clave de la sesión
     * @param string $key Clave
     */
    public function remove($key) {
        $this->start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    /**
     * Verificar si hay un usuario logueado
     * @return bool
     */
    public function isLoggedIn() {
        return $this->has('usuario');
    }
    
    /**
     * Verificar si el usuario es administrador
     * @return bool
     */
    public function isAdmin() {
        return $this->get('rol') === 'admin';
    }
    
    /**
     * Obtener el nombre del usuario actual
     * @return string|null
     */
    public function getUser() {
        return $this->get('usuario');
    }
    
    /**
     * Obtener el rol del usuario actual
     * @return string|null
     */
    public function getRole() {
        return $this->get('rol');
    }
    
    /**
     * Destruir la sesión (logout)
     */
    public function destroy() {
        $this->start();
        $_SESSION = [];
        
        // Destruir la cookie de sesión
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
    }
    
    /**
     * Regenerar ID de sesión (seguridad)
     */
    public function regenerate() {
        $this->start();
        session_regenerate_id(true);
    }
}
?>
