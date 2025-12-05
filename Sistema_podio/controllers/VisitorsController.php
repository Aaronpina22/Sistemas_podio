<?php
/**
 * VisitorsController - Maneja CRUD de visitantes
 */
class VisitorsController extends Controller {
  
  /**
   * Muestra el formulario de registro y procesa el registro de visitantes
   */
  public function register() {
    $this->requireAuth();
    
    $errores = [];
    $mensaje = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Validar datos
      $nombre = trim($_POST['nombre'] ?? '');
      $apellido = trim($_POST['apellido'] ?? '');
      $cedula = trim($_POST['cedula'] ?? '');
      $telefono = trim($_POST['telefono'] ?? '');
      $autorizado_por = trim($_POST['autorizado_por'] ?? '');
      $asunto = trim($_POST['asunto'] ?? '');
      $observaciones = trim($_POST['observaciones'] ?? '');
      $piso_destino = trim($_POST['piso_destino'] ?? '');
      
      if (empty($nombre)) $errores[] = 'El nombre es requerido.';
      if (empty($apellido)) $errores[] = 'El apellido es requerido.';
      if (empty($cedula)) $errores[] = 'La cédula es requerida.';
      if (empty($telefono)) $errores[] = 'El teléfono es requerido.';
      if (empty($autorizado_por)) $errores[] = 'El campo "Autorizado por" es requerido.';
      if (empty($asunto)) $errores[] = 'El asunto es requerido.';
      if (empty($piso_destino)) $errores[] = 'El piso destino es requerido.';
      
      if (empty($errores)) {
        $visitorModel = $this->loadModel('Visitor');
        
        $data = [
          'nombre' => $nombre,
          'apellido' => $apellido,
          'cedula' => $cedula,
          'telefono' => $telefono,
          'autorizado_por' => $autorizado_por,
          'asunto' => $asunto,
          'observaciones' => $observaciones,
          'piso_destino' => $piso_destino
        ];
        
        $result = $visitorModel->create($data);
        
        if ($result) {
          $mensaje = '✅ Visitante registrado exitosamente.';
          // Limpiar POST para evitar reenvío
          $_POST = [];
        } else {
          $errores[] = 'Error al registrar el visitante.';
        }
      }
    }
    
    $this->loadView('visitors/register', [
      'errores' => $errores,
      'mensaje' => $mensaje
    ]);
  }
  
  /**
   * Lista visitantes con filtros y paginación
   */
  public function list() {
    $this->requireAuth();
    
    // Obtener filtros
    $cedula = $_GET['cedula'] ?? '';
    $fecha = $_GET['fecha'] ?? '';
    $piso = $_GET['piso'] ?? '';
    
    $filters = [
      'cedula' => $cedula,
      'nombre' => $_GET['nombre'] ?? '',
      'fecha_inicio' => $fecha,
      'fecha_fin' => $fecha,
      'piso' => $piso
    ];
    
    // Paginación
    $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $limit = 50; // Mostrar 50 registros por página
    $offset = ($pagina - 1) * $limit;
    
    $visitorModel = $this->loadModel('Visitor');
    
    // Obtener visitantes y total
    $visitantes = $visitorModel->getAll($filters, $pagina, $limit);
    $totalRegistros = $visitorModel->getTotalCount($filters);
    $total_paginas = ceil($totalRegistros / $limit);
    
    // Lista de pisos disponibles
    $pisos = ['OAC', 'Farmacia', 'Archivos', 'Piso MZ', 'Piso 1', 'Piso 2', 'Piso 3', 'Piso 4', 'Piso 5', 'Piso 6', 'Piso 7', 'Piso 8', 'Piso 9'];
    
    // Obtener rol del usuario
    $rol = $_SESSION['rol'] ?? '';
    $admin_ROLE = 'Admin';
    
    $this->loadView('visitors/list', [
      'visitantes' => $visitantes,
      'filters' => $filters,
      'cedula' => $cedula,
      'fecha' => $fecha,
      'piso' => $piso,
      'pisos' => $pisos,
      'pagina' => $pagina,
      'total_paginas' => $total_paginas,
      'totalRegistros' => $totalRegistros,
      'offset' => $offset,
      'rol' => $rol,
      'admin_ROLE' => $admin_ROLE
    ]);
  }
  
  /**
   * Muestra el formulario de edición
   */
  public function edit() {
    $this->requireAuth();
    
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
      $this->redirect('consulta.php');
      return;
    }
    
    $visitorModel = $this->loadModel('Visitor');
    $visitante = $visitorModel->getById($id);
    
    if (!$visitante) {
      $this->redirect('consulta.php');
      return;
    }
    
    // Lista de pisos disponibles
    $pisos = ['OAC', 'Farmacia', 'Archivos', 'Piso MZ', 'Piso 1', 'Piso 2', 'Piso 3', 'Piso 4', 'Piso 5', 'Piso 6', 'Piso 7', 'Piso 8', 'Piso 9'];
    
    $this->loadView('visitors/edit', [
      'visitante' => $visitante,
      'pisos' => $pisos,
      'error' => ''
    ]);
  }
  
  /**
   * Procesa la actualización de un visitante
   */
  public function update() {
    $this->requireAuth();
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $this->redirect('consulta.php');
      return;
    }
    
    $id = $_POST['id'] ?? null;
    
    if (!$id) {
      $this->redirect('consulta.php');
      return;
    }
    
    $data = [
      'nombre' => trim($_POST['nombre'] ?? ''),
      'apellido' => trim($_POST['apellido'] ?? ''),
      'cedula' => trim($_POST['cedula'] ?? ''),
      'telefono' => trim($_POST['telefono'] ?? ''),
      'autorizado_por' => trim($_POST['autorizado_por'] ?? ''),
      'asunto' => trim($_POST['asunto'] ?? ''),
      'observaciones' => trim($_POST['observaciones'] ?? ''),
      'piso_destino' => trim($_POST['piso_destino'] ?? '')
    ];
    
    $visitorModel = $this->loadModel('Visitor');
    $result = $visitorModel->update($id, $data);
    
    if ($result) {
      $this->redirect('consulta.php?exito=1');
    } else {
      $this->redirect('editar.php?id=' . $id . '&error=1');
    }
  }
  
  /**
   * Bloquea un visitante
   */
  public function block() {
    $this->requireAuth();
    
    // Solo admin puede bloquear
    if (!$this->isAdmin()) {
      $this->redirect('consulta.php');
      return;
    }
    
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
      $this->redirect('consulta.php');
      return;
    }
    
    $visitorModel = $this->loadModel('Visitor');
    $result = $visitorModel->block($id);
    
    if ($result) {
      $this->redirect('consulta.php?bloqueado=1');
    } else {
      $this->redirect('consulta.php?error=1');
    }
  }
}
?>
