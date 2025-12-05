<?php
/**
 * AuthController - Maneja autenticación y sesiones
 */
class AuthController extends Controller {
  
  /**
   * Muestra el formulario de login y procesa la autenticación
   */
  public function login() {
    // Si ya está autenticado, redirigir a registro
    if ($this->isAuthenticated()) {
      $this->redirect('index.php?route=visitors/register');
      return;
    }
    
    $error = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Sanitizar entrada
      $usuario = trim(filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '');
      $clave = $_POST['clave'] ?? '';
      
      if ($usuario === '' || $clave === '') {
        $error = 'Por favor ingresa usuario y contraseña.';
      } else {
        // Cargar modelo de usuario
        $userModel = $this->loadModel('User');
        $userData = $userModel->authenticate($usuario, $clave);
        
        if ($userData) {
          // Seguridad de sesión
          session_regenerate_id(true);
          
          // Guardar datos en sesión
          $_SESSION['usuario_id'] = (int)$userData['user_id'];
          $_SESSION['usuario'] = $userData['usuario'];
          $_SESSION['rol_id'] = (int)$userData['rol_id'];
          $_SESSION['rol'] = $userModel->getRoleName($_SESSION['rol_id']);
          
          // Redirigir a registro de visitantes
          $this->redirect('index.php?route=visitors/register');
          return;
        } else {
          $error = 'Usuario o contraseña incorrectos.';
        }
      }
    }
    
    // Mostrar vista de login
    $this->loadView('auth/login', ['error' => $error]);
  }
  
  /**
   * Cierra la sesión del usuario
   */
  public function logout() {
    // Destruir sesión
    session_unset();
    session_destroy();
    
    // Redirigir al login
    $this->redirect('index.php?route=auth/login');
  }
}
?>
