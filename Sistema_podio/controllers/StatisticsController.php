<?php
/**
 * StatisticsController - Maneja estadísticas de visitantes
 */
class StatisticsController extends Controller {
  
  /**
   * Muestra las estadísticas de visitantes
   */
  public function index() {
    $this->requireAuth();
    
    $visitorModel = $this->loadModel('Visitor');
    
    // Obtener estadísticas semanales
    $datos_grafico_semana = $visitorModel->getStatistics('week');
    $piso_semana = $visitorModel->getMostVisitedFloor('week');
    
    // Obtener estadísticas mensuales
    $datos_grafico = $visitorModel->getStatistics('month');
    $piso_mes = $visitorModel->getMostVisitedFloor('month');
    
    $this->loadView('statistics/index', [
      'datos_grafico_semana' => $datos_grafico_semana,
      'piso_semana' => $piso_semana,
      'datos_grafico' => $datos_grafico,
      'piso_mes' => $piso_mes
    ]);
  }
}
?>
