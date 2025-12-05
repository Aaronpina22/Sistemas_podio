<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitantes Registrados | Sistema Podio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="style/admin.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light">

  <?php include __DIR__ . '/../layouts/header.php'; ?>

  <div class="container-fluid fade-in my-4">
    
    <!-- Banner -->
    <div class="alert alert-warning text-center border-warning border-2 border-start-0 border-end-0 rounded-0 shadow-sm mb-4" role="alert">
      <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-alt me-2"></i>Lista de Ingreso al Edificio</h5>
    </div>

    <!-- Filtros Card -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-primary text-dark py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-filter me-2"></i>Filtros de Búsqueda</h6>
      </div>
      <div class="card-body bg-white">
        <form method="GET" class="row g-3">
          <div class="col-md-3">
            <div class="form-floating">
              <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Cédula" value="<?= htmlspecialchars($cedula) ?>">
              <label for="cedula">Cédula</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-floating">
              <input type="date" class="form-control" id="fecha" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
              <label for="fecha">Fecha</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-floating">
              <select class="form-select" id="piso" name="piso">
                <option value="">Todos los pisos</option>
                <?php foreach ($pisos as $p): ?>
                  <option value="<?= htmlspecialchars($p) ?>" <?= ($piso === $p) ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                <?php endforeach; ?>
              </select>
              <label for="piso">Piso</label>
            </div>
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
              <i class="fas fa-search me-2"></i>Filtrar
            </button>
          </div>
        </form>

        <?php if ($rol === $admin_ROLE): ?>
        <div class="mt-3 pt-3 border-top">
          <form method="GET" action="exportar_excel.php" class="d-inline">
            <input type="hidden" name="cedula" value="<?= htmlspecialchars($cedula) ?>">
            <input type="hidden" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
            <input type="hidden" name="piso" value="<?= htmlspecialchars($piso) ?>">
            <button type="submit" class="btn btn-success shadow-sm">
              <i class="fas fa-file-excel me-2"></i>Exportar a Excel
            </button>
          </form>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Tabla Card -->
    <div class="card shadow-sm border-0">
      <div class="card-header bg-primary text-dark py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-users me-2"></i>Registros de Visitantes</h6>
        <span class="badge bg-secondary"><?= $totalRegistros ?> registros</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-warning">
              <tr>
                <th class="ps-3">#</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Cédula</th>
                <th>Teléfono</th>
                <th>Autorizado por</th>
                <th>Piso</th>
                <th>Fecha</th>
                <th>Asunto</th>
                <th>Observaciones</th>
                <th>Registrado por</th>
                <?php if ($rol === $admin_ROLE): ?>
                  <th class="text-center">Acciones</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php if (!$visitantes): ?>
                <tr>
                  <td colspan="<?= ($rol === $admin_ROLE) ? '12' : '11' ?>" class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    No hay registros disponibles con los filtros seleccionados.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($visitantes as $i => $v): ?>
                  <tr>
                    <td class="ps-3 text-muted"><?= ($offset + $i + 1) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($v['nombre']) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($v['apellido']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($v['cedula']) ?></span></td>
                    <td><?= htmlspecialchars($v['telefono']) ?></td>
                    <td><?= htmlspecialchars($v['autorizado_por']) ?></td>
                    <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($v['piso_destino']) ?></span></td>
                    <td><?= date('d/m/Y', strtotime($v['fecha_registro'])) ?></td>
                    <td><?= htmlspecialchars($v['asunto'] ?? '-') ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($v['observaciones'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($v['nombre_usuario'] ?? 'Desconocido') ?></td>
                    
                    <?php if ($rol === $admin_ROLE): ?>
                      <td class="text-center">
                        <form method="GET" action="editar.php" class="d-inline">
                          <input type="hidden" name="id" value="<?= $v['id'] ?>">
                          <button type="submit" class="btn btn-sm btn-outline-primary" title="Editar">
                            <i class="fas fa-edit"></i>
                          </button>
                        </form>
                      </td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Paginación -->
      <?php if ($total_paginas > 1): ?>
        <div class="card-footer bg-light">
          <nav aria-label="Paginación">
            <ul class="pagination pagination-sm justify-content-center mb-0">
              <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">
                  <a class="page-link" href="?pagina=<?= $i ?>&cedula=<?= urlencode($cedula) ?>&fecha=<?= urlencode($fecha) ?>&piso=<?= urlencode($piso) ?>">
                    <?= $i ?>
                  </a>
                </li>
              <?php endfor; ?>
            </ul>
          </nav>
        </div>
      <?php endif; ?>
    </div>

    <!-- Botón Volver -->
    <div class="text-center mt-4">
      <a href="registro.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver al Registro
      </a>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
