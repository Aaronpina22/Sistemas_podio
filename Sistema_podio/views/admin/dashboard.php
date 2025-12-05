<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Sistema Podio</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Admin CSS -->
    <link href="style/admin.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <div class="container-fluid px-4 fade-in">
        <h2 class="mb-4 text-gray-800 border-bottom pb-2">Panel de Administración</h2>

        <div class="row g-4">
            <!-- Usuarios -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-left-primary">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Usuarios</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $userCount; ?></div>
                                <a href="index.php?route=admin/users" class="btn btn-sm btn-primary mt-3 shadow-sm">
                                    <i class="fas fa-users-cog fa-sm text-white-50"></i> Gestionar
                                </a>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visitantes -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-left-success">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Visitantes (Total)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $visitorCount; ?></div>
                                <a href="index.php?route=visitors/list" class="btn btn-sm btn-success mt-3 shadow-sm">
                                    <i class="fas fa-list fa-sm text-white-50"></i> Ver Registros
                                </a>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
             <!-- Configuración -->
             <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-left-info">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                             <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Configuración</div>
                                <p class="mb-0 small">Roles y permisos</p>
                                <button class="btn btn-sm btn-secondary mt-3 disabled">
                                    <i class="fas fa-tools fa-sm"></i> En Desarrollo
                                </button>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-cogs fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
