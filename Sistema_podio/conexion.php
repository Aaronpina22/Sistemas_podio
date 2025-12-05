<?php
/**
 * Establece una nueva conexión a la base de datos PostgreSQL
 * @return resource Conexión a la base de datos
 */
function nuevaConexion() {
  // Parámetros de conexión
  $host = "localhost";
  $dbname = "podio2";
  $user = "postgres";
  $password = "150405";
  
  // Cadena de conexión con codificación UTF-8
  $connectionString = "host=$host dbname=$dbname user=$user password=$password options='--client_encoding=UTF8'";
  
  // Intentar conexión
  $conn = pg_connect($connectionString);
  
  if (!$conn) {
    error_log("Error de conexión a PostgreSQL: " . pg_last_error());
    die("❌ Error al conectar con la base de datos.");
  }
  
  // Configurar codificación del cliente
  pg_set_client_encoding($conn, "UTF8");
  
  return $conn;
}
?>
