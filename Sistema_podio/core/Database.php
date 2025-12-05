<?php
/**
 * Database - Clase Singleton para manejo de conexiones PostgreSQL
 */
class Database {
  private static $instance = null;
  private $connection = null;
  
  // Parámetros de conexión
  private $host = "localhost";
  private $dbname = "podio2";
  private $user = "postgres";
  private $password = "150405";
  
  /**
   * Constructor privado (Singleton)
   */
  private function __construct() {
    $this->connect();
  }
  
  /**
   * Obtiene la instancia única de Database
   * @return Database
   */
  public static function getInstance() {
    if (self::$instance === null) {
      self::$instance = new Database();
    }
    return self::$instance;
  }
  
  /**
   * Establece la conexión a PostgreSQL
   */
  private function connect() {
    $connectionString = "host={$this->host} dbname={$this->dbname} user={$this->user} password={$this->password} options='--client_encoding=UTF8'";
    
    $this->connection = pg_connect($connectionString);
    
    if (!$this->connection) {
      error_log("Error de conexión a PostgreSQL: " . pg_last_error());
      die("❌ Error al conectar con la base de datos.");
    }
    
    pg_set_client_encoding($this->connection, "UTF8");
  }
  
  /**
   * Obtiene la conexión activa
   * @return resource
   */
  public function getConnection() {
    return $this->connection;
  }
  
  /**
   * Ejecuta una consulta con parámetros (SELECT)
   * @param string $sql Consulta SQL
   * @param array $params Parámetros para la consulta
   * @return array|false Resultado de la consulta o false en caso de error
   */
  public function query($sql, $params = []) {
    $result = pg_query_params($this->connection, $sql, $params);
    
    if (!$result) {
      error_log("Error en query: " . pg_last_error($this->connection));
      return false;
    }
    
    $rows = [];
    while ($row = pg_fetch_assoc($result)) {
      $rows[] = $row;
    }
    
    pg_free_result($result);
    return $rows;
  }
  
  /**
   * Ejecuta una consulta con parámetros (INSERT, UPDATE, DELETE)
   * @param string $sql Consulta SQL
   * @param array $params Parámetros para la consulta
   * @return bool|int Número de filas afectadas o false en caso de error
   */
  public function execute($sql, $params = []) {
    $result = pg_query_params($this->connection, $sql, $params);
    
    if (!$result) {
      error_log("Error en execute: " . pg_last_error($this->connection));
      return false;
    }
    
    $affectedRows = pg_affected_rows($result);
    pg_free_result($result);
    
    return $affectedRows;
  }
  
  /**
   * Obtiene el resultado de una consulta como objeto
   * @param string $sql Consulta SQL
   * @param array $params Parámetros
   * @return resource|false
   */
  public function queryRaw($sql, $params = []) {
    return pg_query_params($this->connection, $sql, $params);
  }
  
  /**
   * Previene la clonación del objeto (Singleton)
   */
  private function __clone() {}
  
  /**
   * Previene la deserialización del objeto (Singleton)
   */
  public function __wakeup() {
    throw new Exception("No se puede deserializar un singleton.");
  }
}
?>
