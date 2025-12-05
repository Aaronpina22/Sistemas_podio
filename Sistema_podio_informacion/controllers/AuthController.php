<?php
require_once CORE_PATH . 'Controller.php';

/**
 * AuthController - Controlador para autenticación
 */
class AuthController extends Controller {
    
    private $userModel;
    private $sessionModel;
    
    public function __construct() {
        $this->userModel = $this->model('User');
        $this->sessionModel = $this->model('Session');
        $this->sessionModel->start();
    }
    
    /**
     * Mostrar y procesar formulario de login
     */
    public function login() {
        $mensaje = '';
        
        // Si ya está logueado, redirigir al home
        if ($this->sessionModel->isLoggedIn()) {
            $this->redirect('');
            return;
        }
        
        // Procesar formulario POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = $this->post('correo', '');
            $clave = $this->post('clave', '');
            
            // Validar campos
            if (empty($correo) || empty($clave)) {
                $mensaje = "<p style='color:red;'>Todos los campos son requeridos ❌</p>";
            } else {
                // Intentar autenticar
                $user = $this->userModel->authenticate($correo, $clave);
                
                if ($user) {
                    // Guardar en sesión
                    $this->sessionModel->set('usuario', $user['nombre']);
                    $this->sessionModel->set('rol', $user['rol'] ?? 'usuario');
                    $this->sessionModel->regenerate();
                    
                    // Redirigir al home
                    $this->redirect('');
                    return;
                } else {
                    $mensaje = "<p style='color:red;'>Usuario o contraseña incorrectos ❌</p>";
                }
            }
        }
        
        // Mostrar vista de login
        $this->view('auth/login', ['mensaje' => $mensaje]);
    }
    
    /**
     * Mostrar y procesar formulario de registro
     */
    public function register() {
        $mensaje = '';
        
        // Si ya está logueado, redirigir al home
        if ($this->sessionModel->isLoggedIn()) {
            $this->redirect('');
            return;
        }
        
        // Procesar formulario POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $this->post('nombre', '');
            $correo = $this->post('correo', '');
            $clave = $this->post('clave', '');
            $confirmar = $this->post('confirmar', '');
            
            // Validar campos
            if (empty($nombre) || empty($correo) || empty($clave) || empty($confirmar)) {
                $mensaje = "<p style='color:red;'>Todos los campos son requeridos ❌</p>";
            } elseif ($clave !== $confirmar) {
                $mensaje = "<p style='color:red;'>Las contraseñas no coinciden ❌</p>";
            } else {
                // Intentar crear usuario
                $result = $this->userModel->create($nombre, $correo, $clave);
                
                if ($result === true) {
                    $mensaje = "<p style='color:green;'>Registro exitoso ✅ Ya puedes <a href='" . $this->baseUrl('index.php?route=auth/login') . "'>iniciar sesión</a></p>";
                } else {
                    $mensaje = "<p style='color:red;'>$result ❌</p>";
                }
            }
        }
        
        // Mostrar vista de registro
        $this->view('auth/register', ['mensaje' => $mensaje]);
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        $this->sessionModel->destroy();
        $this->redirect('');
    }
}
?>
