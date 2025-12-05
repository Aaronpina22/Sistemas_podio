<?php
function nuevaConexion() {
    // Parámetros de conexión
    $host = "localhost";     // servidor
    $port = "5432";          // puerto por defecto de PostgreSQL
    $dbname = "informacion"; // nombre de tu base de datos
    $user = "postgres";      // tu usuario de PostgreSQL
    $password = "150405";  // tu contraseña

    // Conexión
    $conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

    if (!$conn) {
        die("❌ Error de conexión a la base de datos");
    }

    return $conn;
}
?>
