<div class="col-md-2 sidebar p-0">
    <div class="p-3 text-center border-bottom border-secondary">
        <h5 class="text-white mb-0">
            <i class="fas fa-heartbeat me-2"></i>ONG Gestión
        </h5>
        <small class="text-white-50">Sistema Integral</small>
    </div>
    
    <nav class="nav flex-column p-2">
        <a href="<?= base_url('index.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        
        <?php if (tienePermiso('gestionar_proyectos')): ?>
        <a href="<?= base_url('proyectos/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'proyectos') !== false ? 'active' : '' ?>">
            <i class="fas fa-project-diagram"></i> Proyectos
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_beneficiarios')): ?>
        <a href="<?= base_url('beneficiarios/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'beneficiarios') !== false ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Beneficiarios
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_donantes')): ?>
        <a href="<?= base_url('donantes/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'donantes') !== false ? 'active' : '' ?>">
            <i class="fas fa-hand-holding-heart"></i> Donantes
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_donaciones')): ?>
        <a href="<?= base_url('donaciones/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'donaciones') !== false ? 'active' : '' ?>">
            <i class="fas fa-donate"></i> Donaciones
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_voluntarios')): ?>
        <a href="<?= base_url('voluntarios/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'voluntarios') !== false ? 'active' : '' ?>">
            <i class="fas fa-hands-helping"></i> Voluntarios
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_finanzas')): ?>
        <a href="<?= base_url('finanzas/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'finanzas') !== false ? 'active' : '' ?>">
            <i class="fas fa-coins"></i> Finanzas
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_inventario')): ?>
        <a href="<?= base_url('inventario/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'inventario') !== false ? 'active' : '' ?>">
            <i class="fas fa-boxes"></i> Inventario
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_calendario')): ?>
        <a href="<?= base_url('calendario/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'calendario') !== false ? 'active' : '' ?>">
            <i class="fas fa-calendar-alt"></i> Calendario
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_actividades')): ?>
        <a href="<?= base_url('actividades/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'actividades') !== false ? 'active' : '' ?>">
            <i class="fas fa-tasks"></i> Actividades
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_personas')): ?>
        <a href="<?= base_url('personas/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'personas') !== false ? 'active' : '' ?>">
            <i class="fas fa-id-card"></i> Personas
        </a>
        <?php endif; ?>
        
        <hr class="border-secondary">
        
        <?php if (tienePermiso('generar_reportes')): ?>
        <a href="<?= base_url('reportes/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'reportes') !== false ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i> Informes
        </a>
        <?php endif; ?>
        
        <?php if (tienePermiso('gestionar_usuarios')): ?>
        <a href="<?= base_url('usuarios/index.php') ?>" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'usuarios') !== false ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i> Usuarios
        </a>
        <?php endif; ?>
    </nav>
    
    <div class="mt-auto p-3 border-top border-secondary">
        <a href="<?= base_url('perfil.php') ?>" class="nav-link text-white-50">
            <i class="fas fa-user"></i> Mi Perfil
        </a>
        <a href="<?= base_url('logout.php') ?>" class="nav-link text-white-50">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
    </div>
</div>
