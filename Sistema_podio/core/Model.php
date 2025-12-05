<?php
/**
 * Model - Clase base para todos los modelos
 */
class Model {
  protected $db;
  protected $conn;
  
  /**
   * Constructor - Inicializa la conexión a la base de datos
   */
  public function __construct() {
    $this->db = Database::getInstance();
    $this->conn = $this->db->getConnection();
  }
  
  /**
   * Ejecuta una consulta SELECT
   * @param string $sql Consulta SQL
   * @param array $params Parámetros
   * @return array Resultados
   */
  protected function query($sql, $params = []) {
    return $this->db->query($sql, $params);
  }
  
  /**
   * Ejecuta una consulta INSERT, UPDATE o DELETE
   * @param string $sql Consulta SQL
   * @param array $params Parámetros
   * @return bool|int Filas afectadas o false
   */
  protected function execute($sql, $params = []) {
    return $this->db->execute($sql, $params);
  }
  
  /**
   * Obtiene resultado raw de PostgreSQL
   * @param string $sql Consulta SQL
   * @param array $params Parámetros
   * @return resource|false
   */
  protected function queryRaw($sql, $params = []) {
    return $this->db->queryRaw($sql, $params);
  }
  
  /**
   * Sanitiza una cadena para prevenir XSS
   * @param string $value Valor a sanitizar
   * @return string Valor sanitizado
   */
  protected function sanitize($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
  }
  
  /**
   * Valida que un campo no esté vacío
   * @param mixed $value Valor a validar
   * @return bool
   */
  protected function isNotEmpty($value) {
    return !empty(trim($value));
  }
}
?>
