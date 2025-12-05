<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistema Institucional</title>
  <link rel="stylesheet" href="<?php echo $this->baseUrl('login.css'); ?>">
</head>
<body>
  <div class="form-container">
    <h2>Iniciar Sesión</h2>
    <?php if (!empty($mensaje)) echo $mensaje; ?>
    <form method="POST" action="<?php echo $this->baseUrl('index.php?route=auth/login'); ?>" class="form-card">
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
      <a href="<?php echo $this->baseUrl('index.php?route=auth/register'); ?>" class="btn-secondary">¿No tienes cuenta? Regístrate</a>
      <a href="<?php echo $this->baseUrl(''); ?>" class="btn-secondary">Volver al inicio</a>
    </div>
  </div>
</body>
</html>
