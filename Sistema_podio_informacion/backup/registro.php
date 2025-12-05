<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = $_POST['nombre'] ?? '';
    $correo    = $_POST['correo'] ?? '';
    $clave     = $_POST['clave'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if ($clave !== $confirmar) {
        $mensaje = "<p style='color:red;'>Las contraseñas no coinciden ❌</p>";
    } else {
        $hash = password_hash($clave, PASSWORD_DEFAULT);

        $usuarios = [];
        if (file_exists("usuarios.json")) {
            $usuarios = json_decode(file_get_contents("usuarios.json"), true);
        }

        $usuarios[] = ["nombre" => $nombre, "correo" => $correo, "clave" => $hash, "rol" => "usuario"];
        file_put_contents("usuarios.json", json_encode($usuarios, JSON_PRETTY_PRINT));

        $mensaje = "<p style='color:green;'>Registro exitoso ✅</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro</title>
  <link rel="stylesheet" href="registro.css">
</head>
<body>
  <div class="form-container">
    <h2>Registro de Usuario</h2>
    <?php if (!empty($mensaje)) echo $mensaje; ?>
    <form method="POST" action="registro.php" class="form-card">
      <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>
      </div>
      <div class="form-group">
        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" required>
      </div>
      <div class="form-group">
        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required>
      </div>
      <div class="form-group">
        <label for="confirmar">Confirmar contraseña</label>
        <input type="password" id="confirmar" name="confirmar" required>
      </div>
      <button type="submit" class="btn-primary">Registrarse</button>
    </form>
    <div class="form-links">
      <a href="login.php" class="btn-secondary">¿Ya tienes cuenta? Inicia sesión</a>
      <a href="index.php" class="btn-secondary">Volver al inicio</a>
    </div>
  </div>
</body>
</html>

