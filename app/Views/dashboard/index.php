<?php 
$title = 'Dashboard - ONG Gestión';
$pageTitle = 'Panel de Control';

$moneda = config('simbolo_moneda', '$');
?>

<div class="dashboard-content">
    <div class="row g-4 mb-4">
        <div class="col-md-3 animate-slide">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?= $stats['beneficiarios_activos'] ?? 0 ?></div>
                        <div class="stat-label">Beneficiarios Activos</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <a href="beneficiarios/index.php" class="small text-primary mt-2 d-block">Ver todos →</a>
            </div>
        </div>
        
        <div class="col-md-3 animate-slide animate-delay-1">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?= $stats['voluntarios_activos'] ?? 0 ?></div>
                        <div class="stat-label">Voluntarios Activos</div>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                </div>
                <div class="small text-muted mt-2"><?= $stats['horas_voluntarios'] ?? 0 ?> horas/mes</div>
            </div>
        </div>
        
        <div class="col-md-3 animate-slide animate-delay-2">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?= $stats['proyectos_activos'] ?? 0 ?></div>
                        <div class="stat-label">Proyectos Activos</div>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                </div>
                <div class="small text-muted mt-2"><?= $stats['total_proyectos'] ?? 0 ?> total proyectos</div>
            </div>
        </div>
        
        <div class="col-md-3 animate-slide animate-delay-3">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?= $stats['donaciones_total'] > 0 ? $moneda . number_format($stats['donaciones_total'], 0) : '0' ?></div>
                        <div class="stat-label">Donaciones Recibidas</div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="fas fa-donate"></i>
                    </div>
                </div>
                <a href="donaciones/index.php" class="small text-primary mt-2 d-block">Ver donaciones →</a>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value text-success"><?= $moneda . number_format($stats['ingresos'] ?? 0, 0) ?></div>
                        <div class="stat-label">Ingresos del Año</div>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value text-danger"><?= $moneda . number_format($stats['gastos'] ?? 0, 0) ?></div>
                        <div class="stat-label">Gastos del Año</div>
                    </div>
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?= $stats['items_inventario'] ?? 0 ?></div>
                        <div class="stat-label">Items en Inventario</div>
                    </div>
                    <div class="stat-icon bg-secondary-subtle text-secondary">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
                <div class="small text-muted mt-2">Valor: <?= $moneda . number_format($stats['valor_inventario'] ?? 0, 0) ?></div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value text-<?= ($stats['balance'] ?? 0) >= 0 ? 'success' : 'danger' ?>">
                            <?= $moneda . number_format($stats['balance'] ?? 0, 0) ?>
                        </div>
                        <div class="stat-label">Balance del Año</div>
                    </div>
                    <div class="stat-icon bg-<?= ($stats['balance'] ?? 0) >= 0 ? 'success' : 'danger' ?>-subtle text-<?= ($stats['balance'] ?? 0) >= 0 ? 'success' : 'danger' ?>">
                        <i class="fas fa-scale-balanced"></i>
                    </div>
                </div>
                <a href="finanzas/index.php" class="small text-primary mt-2 d-block">Ver finanzas →</a>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card card bg-white p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?= $stats['total_actividades'] ?? 0 ?></div>
                        <div class="stat-label">Actividades Registradas</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="fas fa-tasks"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2 text-primary"></i>Próximos Eventos</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($proximosEventos)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-calendar-times fa-2x mb-2"></i>
                            <p class="mb-0">No hay eventos próximos</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach (array_slice($proximosEventos, 0, 5) as $evento): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?= htmlspecialchars($evento['titulo']) ?></h6>
                                            <small class="text-muted">
                                                <i class="far fa-clock me-1"></i>
                                                <?= date('d/m H:i', strtotime($evento['fecha_inicio'])) ?>
                                            </small>
                                        </div>
                                        <span class="badge bg-<?= $evento['tipo'] === 'evento' ? 'primary' : ($evento['tipo'] === 'reunion' ? 'warning' : 'info') ?>">
                                            <?= ucfirst($evento['tipo']) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white">
                    <a href="calendario/index.php" class="btn btn-sm btn-primary">Ver Calendario</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2 text-success"></i>Resumen Beneficiarios</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($beneficiarioStats['por_tipo'])): ?>
                        <div class="mb-3">
                            <?php foreach ($beneficiarioStats['por_tipo'] as $tipo): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?= ucfirst($tipo['tipo_beneficiario']) ?></span>
                                    <span class="badge bg-secondary"><?= $tipo['total'] ?></span>
                                </div>
                                <div class="progress mb-3" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: <?= ($tipo['total'] / max(1, $beneficiarioStats['total'])) * 100 ?>%"></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <p>No hay datos de beneficiarios</p>
                        </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="h4 text-success mb-0"><?= $beneficiarioStats['activos'] ?? 0 ?></div>
                            <small class="text-muted">Activos</small>
                        </div>
                        <div class="col-4">
                            <div class="h4 text-warning mb-0"><?= $beneficiarioStats['inactivos'] ?? 0 ?></div>
                            <small class="text-muted">Inactivos</small>
                        </div>
                        <div class="col-4">
                            <div class="h4 text-info mb-0"><?= $beneficiarioStats['egresados'] ?? 0 ?></div>
                            <small class="text-muted">Egresados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mt-2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-hand-holding-usd me-2 text-info"></i>Donaciones Recientes</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($donacionStats['por_mes'])): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mes</th>
                                        <th class="text-end">Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($donacionStats['por_mes'] as $mes): ?>
                                        <tr>
                                            <td><?= date('F', mktime(0, 0, 0, $mes['mes'])) ?></td>
                                            <td class="text-end"><?= $moneda . number_format($mes['total'], 0) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-donate fa-2x mb-2"></i>
                            <p class="mb-0">No hay donaciones registradas</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mt-2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2 text-primary"></i>Accesos Rápidos</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="beneficiarios/index.php" class="btn btn-outline-primary w-100 p-3">
                                <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                Beneficiarios
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="proyectos/index.php" class="btn btn-outline-success w-100 p-3">
                                <i class="fas fa-project-diagram fa-2x mb-2 d-block"></i>
                                Proyectos
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="voluntarios/index.php" class="btn btn-outline-info w-100 p-3">
                                <i class="fas fa-hands-helping fa-2x mb-2 d-block"></i>
                                Voluntarios
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="reportes/index.php" class="btn btn-outline-warning w-100 p-3">
                                <i class="fas fa-file-alt fa-2x mb-2 d-block"></i>
                                Informes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
