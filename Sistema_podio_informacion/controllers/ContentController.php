<?php
require_once CORE_PATH . 'Controller.php';

/**
 * ContentController - Controlador para edición de contenido (solo admin)
 */
class ContentController extends Controller {
    
    private $contentModel;
    private $sessionModel;
    
    public function __construct() {
        $this->contentModel = $this->model('Content');
        $this->sessionModel = $this->model('Session');
        $this->sessionModel->start();
    }
    
    /**
     * Actualizar contenido (AJAX)
     */
    public function update() {
        // Verificar que es admin
        if (!$this->sessionModel->isAdmin()) {
            $this->json(['error' => 'No autorizado'], 403);
            return;
        }
        
        // Leer datos JSON del body
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (!$data) {
            $this->json(['error' => 'Datos inválidos'], 400);
            return;
        }
        
        // Validar datos requeridos
        if (!isset($data['seccion']) || !isset($data['campo']) || !isset($data['valor'])) {
            $this->json(['error' => 'Faltan datos requeridos'], 400);
            return;
        }
        
        $seccion = $data['seccion'];
        $campo = $data['campo'];
        $valor = $data['valor'];
        
        // Actualizar contenido
        $result = $this->contentModel->update($seccion, $campo, $valor);
        
        if ($result === true) {
            $this->json(['success' => true]);
        } else {
            $this->json(['error' => $result], 500);
        }
    }
}
?>
