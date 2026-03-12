<div class="col-md-10 topbar p-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0"><?= $pageTitle ?? 'Panel de Control' ?></h4>
            <small class="text-muted"><?= date('d/m/Y') ?></small>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <small class="d-block text-muted"><?= $_SESSION['username'] ?? 'Usuario' ?></small>
                <span class="badge bg-primary"><?= $_SESSION['rol_nombre'] ?? 'Rol' ?></span>
            </div>
            <div class="dropdown">
                <button class="btn btn-light rounded-circle" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle fa-lg"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i>Perfil</a></li>
                    <li><a class="dropdown-item" href="configuracion/index.php"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
