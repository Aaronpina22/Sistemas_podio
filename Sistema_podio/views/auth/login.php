<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio de Sesión</title>
  <link rel="stylesheet" href="/Sistema_podio/style/login.css?v=<?= time() ?>">
</head>
<body>
  <div class="login-container">
    <header>
      <h1>Iniciar Sesión</h1>
      <p class="subtitulo">Accede para gestionar las visitas</p>
    </header>

    <!-- Mostrar errores si existen -->
    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="login-form">
      <input type="text" name="usuario" placeholder="👤 Usuario" required>
      <input type="password" name="clave" placeholder="🔒 Contraseña" required>
      <button type="submit">Ingresar</button>
    </form>

    <footer>
      <img src="/Sistema_podio/imagenes/atencion ciudadano horizontal.png" alt="Logo institucional" class="logo">
      <p class="pie">© 2025 Gobernación del Estado Lara</p>
    </footer>
  </div>
</body>
</html>
