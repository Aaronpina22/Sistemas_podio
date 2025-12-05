<?php
/**
 * AdminController - Gestiona el panel de administración y usuarios
 */
class AdminController extends Controller {
  
  /**
   * Verifica permisos de administrador
   */
  private function checkAdmin() {
    $this->requireAuth();
    if (!$this->isAdmin()) {
      $this->redirect('index.php?route=home/index');
      exit;
    }
  }

  /**
   * Dashboard principal del admin
   */
  public function index() {
    $this->checkAdmin();
    
    $userModel = $this->loadModel('User');
    $stats = $userModel->getStats(); // Necesitamos implementar esto o hacerlo manual aquí

    // Obtener total de visitantes también
    $visitorModel = $this->loadModel('Visitor');
    $visitorCount = $visitorModel->getTotalCount([]);
    
    $this->loadView('admin/dashboard', [
      'userCount' => $stats['users'],
      'visitorCount' => $visitorCount
    ]);
  }
  
  /**
   * Lista todos los usuarios
   */
  public function users() {
    $this->checkAdmin();
    
    $userModel = $this->loadModel('User');
    $users = $userModel->getAll(); // Ya existe en User.php
    
    $this->loadView('admin/users/list', [
      'users' => $users,
      'userModel' => $userModel // Para usar getRoleName en la vista
    ]);
  }
  
  /**
   * Formulario para crear usuario
   */
  public function createUser() {
    $this->checkAdmin();
    
    $errores = [];
    $userModel = $this->loadModel('User');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $usuario = trim($_POST['usuario'] ?? '');
      $clave = $_POST['clave'] ?? '';
      $rol = (int)($_POST['rol'] ?? 0);
      
      if (empty($usuario)) $errores[] = "El usuario es requerido.";
      if (empty($clave)) $errores[] = "La contraseña es requerida.";
      
      if (empty($errores)) {
        // Verificar si usuario ya existe (simple check)
        // Idealmente User model tendría getByUsername, pero podemos intentar crear y manejar error
        // O mejor implementamos getByUsername o similar si falla
        
        $result = $userModel->create([
          'usuario' => $usuario,
          'clave' => $clave,
          'rol' => $rol
        ]);
        
        if ($result) {
          $this->redirect('index.php?route=admin/users&created=1');
          return;
        } else {
          $errores[] = "Error al crear usuario (posible duplicado).";
        }
      }
    }
    
    $this->loadView('admin/users/form', [
      'errores' => $errores,
      'user' => null // null para modo crear
    ]);
  }
  
  /**
   * Editar usuario existente
   */
  public function editUser() {
    $this->checkAdmin();
    
    $id = $_GET['id'] ?? null;
    if (!$id) {
      $this->redirect('index.php?route=admin/users');
      return;
    }
    
    $userModel = $this->loadModel('User');
    $user = $userModel->getById($id);
    
    if (!$user) {
      $this->redirect('index.php?route=admin/users');
      return;
    }
    
    $errores = [];
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $usuario = trim($_POST['usuario'] ?? '');
      $rol = (int)($_POST['rol'] ?? 0);
      $nuevaClave = $_POST['clave'] ?? '';
      
      if (empty($usuario)) $errores[] = "El usuario es requerido.";
      
      if (empty($errores)) {
        // Actualizar datos básicos
        $userModel->update($id, [
          'usuario' => $usuario,
          'rol' => $rol
        ]);
        
        // Actualizar clave si se proporcionó
        if (!empty($nuevaClave)) {
          $userModel->updatePassword($id, $nuevaClave);
        }
        
        $this->redirect('index.php?route=admin/users&updated=1');
        return;
      }
    }
    
    $this->loadView('admin/users/form', [
      'errores' => $errores,
      'user' => $user
    ]);
  }
  
  /**
   * Eliminar usuario
   */
  public function deleteUser() {
    $this->checkAdmin();
    
    $id = $_GET['id'] ?? null;
    
    if ($id) {
      // Evitar que se borre a sí mismo
      if ($id == $_SESSION['usuario_id']) {
        // Error: no puedes borrarte a ti mismo
      } else {
        $userModel = $this->loadModel('User');
        $userModel->delete($id);
      }
    }
    
    $this->redirect('index.php?route=admin/users&deleted=1');
  }
}
?>
