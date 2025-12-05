<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Visitantes | Sistema Podio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="style/admin.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light">

  <?php include __DIR__ . '/../layouts/header.php'; ?>

  <div class="container fade-in my-4">
    
    <!-- Banner de Atención -->
    <div class="alert alert-warning text-center border-warning border-2 border-start-0 border-end-0 rounded-0 shadow-sm mb-4" role="alert">
      <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-bullhorn me-2"></i>Atención al Ciudadano</h5>
    </div>

    <!-- Bienvenida -->
    <div class="text-center mb-4">
      <span class="badge bg-light text-dark border shadow-sm px-3 py-2 rounded-pill fs-6">
        <i class="fas fa-user-check me-2"></i>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?>
      </span>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8 col-xl-7">
        
        <!-- Mensajes de Estado -->
        <?php if (isset($_GET['exito'])): ?>
          <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> <strong>¡Listo!</strong> Registro realizado con éxito.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
          <div class="alert alert-danger shadow-sm">
             <ul class="mb-0 ps-3">
              <?php foreach ($errores as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if ($mensaje): ?>
          <div class="alert alert-success shadow-sm">
            <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($mensaje) ?>
          </div>
        <?php endif; ?>

        <!-- Formulario Card -->
        <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
          <div class="card-header py-3">
             <h4 class="mb-0 fw-bold text-center"><i class="fas fa-address-book me-2"></i>Nuevo Registro de Visita</h4>
          </div>
          <div class="card-body p-4 p-md-5 bg-white">
            
            <form method="POST" class="needs-validation" novalidate>
              <div class="row g-3">
                
                <!-- Datos Personales -->
                <div class="col-12"><h6 class="text-muted border-bottom pb-2 mb-3">Datos del Visitante</h6></div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required>
                    <label for="nombre">Nombre</label>
                  </div>
                </div>
                <div class="col-md-6">
                   <div class="form-floating">
                    <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" required>
                    <label for="apellido">Apellido</label>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Cédula" required>
                    <label for="cedula">Cédula</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Teléfono" required>
                    <label for="telefono">Teléfono</label>
                  </div>
                </div>

                <!-- Datos de Visita -->
                <div class="col-12 mt-4"><h6 class="text-muted border-bottom pb-2 mb-3">Detalles de la Visita</h6></div>

                <div class="col-md-6">
                   <div class="form-floating">
                    <input type="text" class="form-control" id="autorizado_por" name="autorizado_por" placeholder="Autorizado Por" required>
                    <label for="autorizado_por">Autorizado Por</label>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-floating">
                    <select class="form-select" id="piso_destino" name="piso_destino" required>
                      <option value="" selected disabled>Seleccione...</option>
                      <option value="OAC">OAC</option>
                      <option value="Farmacia">Farmacia</option>
                      <option value="Archivos">Archivos</option>
                      <option value="Piso MZ">Piso MZ</option>
                      <option value="Piso 1">Piso 1</option>
                      <option value="Piso 2">Piso 2</option>
                      <option value="Piso 3">Piso 3</option>
                      <option value="Piso 4">Piso 4</option>
                      <option value="Piso 5">Piso 5</option>
                      <option value="Piso 6">Piso 6</option>
                      <option value="Piso 7">Piso 7</option>
                      <option value="Piso 8">Piso 8</option>
                      <option value="Piso 9">Piso 9</option>
                    </select>
                    <label for="piso_destino">Piso de Destino</label>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="asunto" name="asunto" placeholder="Asunto" required>
                    <label for="asunto">Asunto / Motivo</label>
                  </div>
                </div>

                <div class="col-12">
                   <div class="form-floating">
                    <textarea class="form-control" id="observaciones" name="observaciones" placeholder="Comentarios" style="height: 100px"></textarea>
                    <label for="observaciones">Observaciones (Opcional)</label>
                  </div>
                </div>

                <div class="col-12 mt-4 d-grid gap-2">
                  <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                    <i class="fas fa-save me-2"></i>Registrar Entrada
                  </button>
                  <a href="consulta.php" class="btn btn-outline-secondary">
                    <i class="fas fa-list me-2"></i>Ver Historial
                  </a>
                </div>

              </div>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Simple script to prevent double submission
    document.querySelector("form").addEventListener("submit", function(e) {
      const boton = this.querySelector("button[type='submit']");
      if(this.checkValidity()){
        boton.disabled = true;
        boton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Guardando...';
      }
    });
  </script>
</body>
</html>
