<header class="main-header">
  <div class="header-flex">
    <img src="imagenes/atencion ciudadano vertical .png" alt="Logo Institucional" class="logo-header">
    <h1>📋 Sistema Podio</h1>
  </div>

  <div class="botones-header">
    <a href="logout.php" class="boton-secundario">Cerrar sesión</a>
    <?php if (isset($_SESSION['rol_id']) && $_SESSION['rol_id'] == 1): ?>
      <a href="index.php?route=admin/index" class="boton-secundario derecha">⚙️ Panel Admin</a>
      <a href="index.php?route=statistics/index" class="boton-secundario derecha">📊 Estadísticas</a>
    <?php endif; ?>
  </div>
</header>