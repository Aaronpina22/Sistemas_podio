<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Sistema institucional para gestión de visitantes y accesos." />
  <meta property="og:title" content="Sistema Institucional de Accesos" />
  <meta property="og:description" content="Optimiza el control de acceso con seguridad y eficiencia." />
  <meta property="og:image" content="assets/logo.png" />
  <title><?php echo $pageTitle ?? 'Sistema Institucional'; ?></title>
  <link rel="stylesheet" href="<?php echo $this->baseUrl('style.css'); ?>" />
  <?php if (isset($extraCSS)): ?>
    <?php foreach ($extraCSS as $css): ?>
      <link rel="stylesheet" href="<?php echo $this->baseUrl($css); ?>" />
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body>

<header class="main-header">
  <!-- Logo a la izquierda -->
  <div class="logo-container">
    <a href="<?php echo $this->baseUrl(''); ?>">
      <img src="<?php echo $this->baseUrl('assets/atencion ciudadano vertical .png'); ?>" alt="Logo institucional" class="logo-img" />
    </a>
  </div>

  <!-- Menú hamburguesa (visible solo en móvil) -->
  <div class="menu-toggle" onclick="toggleMenu()">☰</div>

  <!-- Navegación -->
  <nav class="nav-links" id="navMenu">
    <a href="<?php echo $this->baseUrl(''); ?>#inicio">Inicio</a>
    <a href="<?php echo $this->baseUrl(''); ?>#uso-sistema">Uso del sistema</a>
    <a href="<?php echo $this->baseUrl(''); ?>#equipo">Equipo</a>
    <a href="<?php echo $this->baseUrl(''); ?>#empresa">Empresa</a>
    <?php if (isset($usuario) && $usuario): ?>
      <div class="user-welcome">
        <span class="welcome-text">Hola, <strong><?php echo htmlspecialchars($usuario); ?></strong></span>
        <span class="role-badge <?php echo $rol === 'admin' ? 'role-admin' : 'role-user'; ?>">
          <?php echo $rol === 'admin' ? 'Administrador' : 'Usuario'; ?>
        </span>
      </div>
      <a href="<?php echo $this->baseUrl('index.php?route=auth/logout'); ?>" class="btn-logout">Cerrar sesión</a>
    <?php else: ?>
      <a href="<?php echo $this->baseUrl('index.php?route=auth/login'); ?>" class="btn-login">Login</a>
    <?php endif; ?>
  </nav>
</header>
