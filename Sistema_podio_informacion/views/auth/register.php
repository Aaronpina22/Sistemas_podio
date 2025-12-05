<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro - Sistema Institucional</title>
  <link rel="stylesheet" href="<?php echo $this->baseUrl('registro.css'); ?>">
</head>
<body>
  <div class="form-container">
    <h2>Registro de Usuario</h2>
    <?php if (!empty($mensaje)) echo $mensaje; ?>
    <form method="POST" action="<?php echo $this->baseUrl('index.php?route=auth/register'); ?>" class="form-card">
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
      <a href="<?php echo $this->baseUrl('index.php?route=auth/login'); ?>" class="btn-secondary">¿Ya tienes cuenta? Inicia sesión</a>
      <a href="<?php echo $this->baseUrl(''); ?>" class="btn-secondary">Volver al inicio</a>
    </div>
  </div>
</body>
</html>
