<?php
require_once CORE_PATH . 'Controller.php';

/**
 * HomeController - Controlador para la página principal
 */
class HomeController extends Controller {
    
    private $contentModel;
    private $sessionModel;
    
    public function __construct() {
        $this->contentModel = $this->model('Content');
        $this->sessionModel = $this->model('Session');
        $this->sessionModel->start();
    }
    
    /**
     * Página principal
     */
    public function index() {
        // Obtener contenido
        $contenido = $this->contentModel->get();
        
        // Verificar si es admin
        $esAdmin = $this->sessionModel->isAdmin();
        
        // Datos para la vista
        $data = [
            'contenido' => $contenido,
            'esAdmin' => $esAdmin,
            'usuario' => $this->sessionModel->getUser(),
            'rol' => $this->sessionModel->getRole()
        ];
        
        // Renderizar vista
        $this->view('home/index', $data);
    }
}
?>
