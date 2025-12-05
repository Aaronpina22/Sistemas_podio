<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $user ? 'Editar Usuario' : 'Nuevo Usuario'; ?> | Sistema Podio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="style/admin.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/../../layouts/header.php'; ?>

    <div class="container fade-in">
         <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                
                <div class="mb-3">
                     <a href="index.php?route=admin/users" class="text-decoration-none text-muted">
                        <i class="fas fa-arrow-left"></i> Volver al listado
                    </a>
                </div>

                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <i class="fas fa-user-circle fa-4x mb-2"></i>
                        <h3 class="mb-0 fw-bold">
                            <?php echo $user ? 'Editar Usuario' : 'Nuevo Usuario'; ?>
                        </h3>
                    </div>
                    <div class="card-body p-5">
                        
                        <?php if (!empty($errores)): ?>
                            <div class="alert alert-danger shadow-sm">
                                <ul class="mb-0">
                                    <?php foreach ($errores as $error): ?>
                                        <li><i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="usuario" name="usuario" 
                                       placeholder="Nombre de usuario"
                                       value="<?php echo $user ? htmlspecialchars($user['usuario']) : ''; ?>" required>
                                <label for="usuario"><i class="fas fa-user me-2 text-muted"></i>Nombre de Usuario</label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="clave" name="clave" 
                                       placeholder="Contraseña"
                                       <?php echo $user ? '' : 'required'; ?>>
                                <label for="clave"><i class="fas fa-lock me-2 text-muted"></i><?php echo $user ? 'Nueva Contraseña' : 'Contraseña'; ?></label>
                                <?php if ($user): ?>
                                    <div class="form-text text-muted ms-2"><small>Dejar en blanco para mantener la actual.</small></div>
                                <?php endif; ?>
                            </div>

                            <div class="form-floating mb-4">
                                <select class="form-select" id="rol" name="rol" required>
                                    <option value="1" <?php echo ($user && $user['rol'] == 1) ? 'selected' : ''; ?>>Administrador</option>
                                    <option value="2" <?php echo ($user && $user['rol'] == 2) ? 'selected' : ''; ?>>Recepcionista</option>
                                    <option value="3" <?php echo ($user && $user['rol'] == 3) ? 'selected' : ''; ?>>Consulta</option>
                                </select>
                                <label for="rol"><i class="fas fa-user-tag me-2 text-muted"></i>Rol del Usuario</label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fas fa-save me-2"></i> Guardar Cambios
                                </button>
                                <a href="index.php?route=admin/users" class="btn btn-light btn-lg text-muted">
                                    Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
