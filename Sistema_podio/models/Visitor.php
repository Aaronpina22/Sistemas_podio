<?php
/**
 * Visitor - Modelo para la tabla de visitantes
 */
class Visitor extends Model {
  
  /**
   * Crea un nuevo visitante
   * @param array $data Datos del visitante
   * @return bool|int ID del visitante creado o false
   */
  public function create($data) {
    $sql = "
      INSERT INTO visitantes (
        nombre, apellido, cedula, telefono, 
        autorizado_por, asunto, observaciones, 
        piso_destino, usuario_id, fecha_registro
      ) VALUES (
        $1, $2, $3, $4, $5, $6, $7, $8, $9, NOW()
      ) RETURNING id
    ";
    
    $params = [
      $this->sanitize($data['nombre']),
      $this->sanitize($data['apellido']),
      $this->sanitize($data['cedula']),
      $this->sanitize($data['telefono']),
      $this->sanitize($data['autorizado_por']),
      $this->sanitize($data['asunto']),
      $this->sanitize($data['observaciones'] ?? ''),
      $this->sanitize($data['piso_destino']),
      $_SESSION['usuario_id'] ?? null  // Guardar ID del usuario que registra
    ];
    
    $result = $this->queryRaw($sql, $params);
    
    if ($result && pg_num_rows($result) > 0) {
      $row = pg_fetch_assoc($result);
      pg_free_result($result);
      return $row['id'];
    }
    
    return false;
  }
  
  /**
   * Obtiene todos los visitantes con filtros y paginación
   * @param array $filters Filtros de búsqueda
   * @param int $page Página actual
   * @param int $limit Registros por página
   * @return array Lista de visitantes
   */
  public function getAll($filters = [], $page = 1, $limit = 10) {
    $offset = ($page - 1) * $limit;
    
    $sql = "
      SELECT 
        v.id, v.nombre, v.apellido, v.cedula, v.telefono,
        v.autorizado_por, v.asunto, v.observaciones,
        v.piso_destino, v.fecha_registro,
        u.usuario as nombre_usuario
      FROM visitantes v
      LEFT JOIN usuarios u ON v.usuario_id = u.id
      WHERE 1=1
    ";
    
    $params = [];
    $paramCount = 1;
    
    // Aplicar filtros
    if (!empty($filters['cedula'])) {
      $sql .= " AND v.cedula LIKE $" . $paramCount++;
      $params[] = '%' . $filters['cedula'] . '%';
    }
    
    if (!empty($filters['nombre'])) {
      $sql .= " AND (v.nombre ILIKE $" . $paramCount++ . " OR v.apellido ILIKE $" . $paramCount++ . ")";
      $searchTerm = '%' . $filters['nombre'] . '%';
      $params[] = $searchTerm;
      $params[] = $searchTerm;
    }
    
    if (!empty($filters['fecha_inicio'])) {
      $sql .= " AND v.fecha_registro >= $" . $paramCount++;
      $params[] = $filters['fecha_inicio'];
    }
    
    if (!empty($filters['fecha_fin'])) {
      $sql .= " AND v.fecha_registro <= $" . $paramCount++;
      $params[] = $filters['fecha_fin'] . ' 23:59:59';
    }
    
    if (!empty($filters['piso'])) {
      $sql .= " AND v.piso_destino = $" . $paramCount++;
      $params[] = $filters['piso'];
    }
    
    $sql .= " ORDER BY v.fecha_registro DESC";
    $sql .= " LIMIT $" . $paramCount++ . " OFFSET $" . $paramCount++;
    $params[] = $limit;
    $params[] = $offset;
    
    return $this->query($sql, $params);
  }
  
  /**
   * Obtiene el total de visitantes con filtros
   * @param array $filters Filtros de búsqueda
   * @return int Total de registros
   */
  public function getTotalCount($filters = []) {
    $sql = "SELECT COUNT(*) as total FROM visitantes WHERE 1=1";
    
    $params = [];
    $paramCount = 1;
    
    // Aplicar los mismos filtros que en getAll
    if (!empty($filters['cedula'])) {
      $sql .= " AND cedula LIKE $" . $paramCount++;
      $params[] = '%' . $filters['cedula'] . '%';
    }
    
    if (!empty($filters['nombre'])) {
      $sql .= " AND (nombre ILIKE $" . $paramCount++ . " OR apellido ILIKE $" . $paramCount++ . ")";
      $searchTerm = '%' . $filters['nombre'] . '%';
      $params[] = $searchTerm;
      $params[] = $searchTerm;
    }
    
    if (!empty($filters['fecha_inicio'])) {
      $sql .= " AND fecha_registro >= $" . $paramCount++;
      $params[] = $filters['fecha_inicio'];
    }
    
    if (!empty($filters['fecha_fin'])) {
      $sql .= " AND fecha_registro <= $" . $paramCount++;
      $params[] = $filters['fecha_fin'] . ' 23:59:59';
    }
    
    if (!empty($filters['piso'])) {
      $sql .= " AND piso_destino = $" . $paramCount++;
      $params[] = $filters['piso'];
    }
    
    $result = $this->query($sql, $params);
    return $result[0]['total'] ?? 0;
  }
  
  /**
   * Obtiene un visitante por ID
   * @param int $id ID del visitante
   * @return array|null Datos del visitante
   */
  public function getById($id) {
    $sql = "
      SELECT 
        id, nombre, apellido, cedula, telefono,
        autorizado_por, asunto, observaciones,
        piso_destino, fecha_registro
      FROM visitantes
      WHERE id = $1
    ";
    
    $visitors = $this->query($sql, [$id]);
    return $visitors[0] ?? null;
  }
  
  /**
   * Actualiza un visitante
   * @param int $id ID del visitante
   * @param array $data Datos a actualizar
   * @return bool Éxito de la operación
   */
  public function update($id, $data) {
    $sql = "
      UPDATE visitantes SET
        nombre = $1,
        apellido = $2,
        cedula = $3,
        telefono = $4,
        autorizado_por = $5,
        asunto = $6,
        observaciones = $7,
        piso_destino = $8
      WHERE id = $9
    ";
    
    $params = [
      $this->sanitize($data['nombre']),
      $this->sanitize($data['apellido']),
      $this->sanitize($data['cedula']),
      $this->sanitize($data['telefono']),
      $this->sanitize($data['autorizado_por']),
      $this->sanitize($data['asunto']),
      $this->sanitize($data['observaciones'] ?? ''),
      $this->sanitize($data['piso_destino']),
      $id
    ];
    
    return $this->execute($sql, $params) !== false;
  }
  
  /**
   * Bloquea un visitante
   * @param int $id ID del visitante
   * @return bool Éxito de la operación
   */
  public function block($id) {
    // Nota: Esta funcionalidad requiere que la tabla visitantes tenga la columna 'bloqueado'
    // Si la columna no existe, esta función retornará false
    try {
      $sql = "UPDATE visitantes SET bloqueado = TRUE WHERE id = $1";
      return $this->execute($sql, [$id]) !== false;
    } catch (Exception $e) {
      error_log("Error al bloquear visitante: " . $e->getMessage());
      return false;
    }
  }
  
  /**
   * Obtiene estadísticas de visitas por piso
   * @param string $period Período: 'week' o 'month'
   * @return array Estadísticas
   */
  public function getStatistics($period = 'month') {
    // Usar períodos móviles en lugar de períodos de calendario
    $dateCondition = $period === 'week' 
      ? "fecha_registro >= NOW() - INTERVAL '7 days'"
      : "fecha_registro >= NOW() - INTERVAL '30 days'";
    
    $sql = "
      SELECT 
        piso_destino,
        COUNT(*) as visitas
      FROM visitantes
      WHERE $dateCondition
      GROUP BY piso_destino
      ORDER BY visitas DESC
    ";
    
    return $this->query($sql);
  }
  
  /**
   * Obtiene el piso más visitado en un período
   * @param string $period Período: 'week' o 'month'
   * @return array|null Piso más visitado
   */
  public function getMostVisitedFloor($period = 'month') {
    $stats = $this->getStatistics($period);
    return $stats[0] ?? null;
  }
}
?>
