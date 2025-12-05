<?php
/**
 * ExportController - Maneja exportaciones de datos
 */
class ExportController extends Controller {
  
  /**
   * Exporta visitantes a Excel
   */
  public function toExcel() {
    $this->requireAuth();
    
    // Obtener filtros de la URL
    $filters = [
      'cedula' => $_GET['cedula'] ?? '',
      'nombre' => $_GET['nombre'] ?? '',
      'fecha_inicio' => $_GET['fecha_inicio'] ?? '',
      'fecha_fin' => $_GET['fecha_fin'] ?? '',
      'piso' => $_GET['piso'] ?? ''
    ];
    
    $visitorModel = $this->loadModel('Visitor');
    
    // Obtener todos los visitantes con filtros (sin paginación)
    $visitantes = $visitorModel->getAll($filters, 1, 10000);
    
    // Configurar headers para descarga
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="visitantes_' . date('Y-m-d_H-i-s') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Generar tabla HTML (Excel puede leer HTML)
    echo "\xEF\xBB\xBF"; // BOM para UTF-8
    echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
    echo '<head>';
    echo '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';
    echo '</head>';
    echo '<body>';
    echo '<table border="1">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Nombre</th>';
    echo '<th>Apellido</th>';
    echo '<th>Cédula</th>';
    echo '<th>Teléfono</th>';
    echo '<th>Autorizado Por</th>';
    echo '<th>Asunto</th>';
    echo '<th>Observaciones</th>';
    echo '<th>Piso Destino</th>';
    echo '<th>Fecha Registro</th>';
    echo '<th>Estado</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    foreach ($visitantes as $v) {
      echo '<tr>';
      echo '<td>' . htmlspecialchars($v['id']) . '</td>';
      echo '<td>' . htmlspecialchars($v['nombre']) . '</td>';
      echo '<td>' . htmlspecialchars($v['apellido']) . '</td>';
      echo '<td>' . htmlspecialchars($v['cedula']) . '</td>';
      echo '<td>' . htmlspecialchars($v['telefono']) . '</td>';
      echo '<td>' . htmlspecialchars($v['autorizado_por']) . '</td>';
      echo '<td>' . htmlspecialchars($v['asunto']) . '</td>';
      echo '<td>' . htmlspecialchars($v['observaciones']) . '</td>';
      echo '<td>' . htmlspecialchars($v['piso_destino']) . '</td>';
      echo '<td>' . htmlspecialchars($v['fecha_registro']) . '</td>';
      echo '<td>' . ($v['bloqueado'] == 't' ? 'Bloqueado' : 'Activo') . '</td>';
      echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</body>';
    echo '</html>';
    
    exit;
  }
}
?>
