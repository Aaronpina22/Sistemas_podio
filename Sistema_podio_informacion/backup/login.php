<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'] ?? '';
    $clave  = $_POST['clave'] ?? '';

    if (!file_exists("usuarios.json")) {
        $mensaje = "<p style='color:red;'>No hay usuarios registrados ❌</p>";
    } else {
        $usuarios = json_decode(file_get_contents("usuarios.json"), true);

        if (is_array($usuarios)) {
            $valido = false;
            foreach ($usuarios as $usuario) {
                if ($correo === $usuario['correo'] && password_verify($clave, $usuario['clave'])) {
                    $_SESSION['usuario'] = $usuario['nombre'];
                    $_SESSION['rol'] = $usuario['rol'] ?? 'usuario';
                    header("Location: index.php"); // redirige a la página principal pública
                    exit;
                }
            }
            if (!$valido) {
                $mensaje = "<p style='color:red;'>Usuario o contraseña incorrectos ❌</p>";
            }
        } else {
            $mensaje = "<p style='color:red;'>Error al leer usuarios ❌</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="form-container">
    <h2>Iniciar Sesión</h2>
    <?php if (!empty($mensaje)) echo $mensaje; ?>
    <form method="POST" action="login.php" class="form-card">
      <div class="form-group">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo" required>
      </div>
      <div class="form-group">
        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required>
      </div>
      <button type="submit" class="btn-primary">Ingresar</button>
    </form>
    <div class="form-links">
      <a href="registro.php" class="btn-secondary">¿No tienes cuenta? Regístrate</a>
      <a href="index.php" class="btn-secondary">Volver al inicio</a>
    </div>
  </div>
</body>
</html>
