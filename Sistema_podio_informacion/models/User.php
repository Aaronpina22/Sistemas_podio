<?php
require_once CORE_PATH . 'Model.php';

/**
 * Modelo User - Gestión de usuarios
 */
class User extends Model {
    
    /**
     * Autenticar usuario
     * @param string $email Email del usuario
     * @param string $password Contraseña
     * @return array|false Datos del usuario o false si falla
     */
    public function authenticate($email, $password) {
        $users = $this->getAll();
        
        if (!$users) {
            return false;
        }
        
        foreach ($users as $user) {
            if ($user['correo'] === $email && password_verify($password, $user['clave'])) {
                // No retornar la contraseña
                unset($user['clave']);
                return $user;
            }
        }
        
        return false;
    }
    
    /**
     * Crear un nuevo usuario
     * @param string $nombre Nombre del usuario
     * @param string $email Email del usuario
     * @param string $password Contraseña
     * @param string $rol Rol del usuario (default: 'usuario')
     * @return bool|string True si éxito, mensaje de error si falla
     */
    public function create($nombre, $email, $password, $rol = 'usuario') {
        // Validar datos
        if (empty($nombre) || empty($email) || empty($password)) {
            return 'Todos los campos son requeridos';
        }
        
        // Validar email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Email inválido';
        }
        
        // Verificar si el email ya existe
        if ($this->findByEmail($email)) {
            return 'El email ya está registrado';
        }
        
        // Hash de la contraseña
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Obtener usuarios actuales
        $users = $this->getAll() ?: [];
        
        // Agregar nuevo usuario
        $users[] = [
            'nombre' => $this->sanitize($nombre),
            'correo' => $this->sanitize($email),
            'clave' => $hashedPassword,
            'rol' => $rol
        ];
        
        // Guardar
        if ($this->writeJson(USERS_FILE, $users)) {
            return true;
        }
        
        return 'Error al guardar el usuario';
    }
    
    /**
     * Buscar usuario por email
     * @param string $email Email del usuario
     * @return array|null Datos del usuario o null
     */
    public function findByEmail($email) {
        $users = $this->getAll();
        
        if (!$users) {
            return null;
        }
        
        foreach ($users as $user) {
            if ($user['correo'] === $email) {
                return $user;
            }
        }
        
        return null;
    }
    
    /**
     * Obtener todos los usuarios
     * @return array|null
     */
    public function getAll() {
        return $this->readJson(USERS_FILE);
    }
    
    /**
     * Verificar si existe al menos un usuario
     * @return bool
     */
    public function hasUsers() {
        $users = $this->getAll();
        return is_array($users) && count($users) > 0;
    }
}
?>
