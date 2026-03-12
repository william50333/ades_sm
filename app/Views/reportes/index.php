<?php 
$title = 'Informes - ONG Gestión';
$pageTitle = 'Informes y Reportes';
include 'layout.php';

$moneda = config('simbolo_moneda', '$');
?>

<div class="dashboard-content">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="get" class="row g-3">
                        <div class="col-auto">
                            <label class="form-label">Año</label>
                            <select name="año" class="form-select">
                                <?php for($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                                    <option value="<?= $i ?>" <?= $año == $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary d-block">
                                <i class="fas fa-filter me-2"></i>Filtrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-users me-2"></i>Beneficiarios</h5>
                    <p class="card-text">Total: <?= $beneficiarioStats['total'] ?? 0 ?></p>
                    <p class="card-text">Activos: <?= $beneficiarioStats['activos'] ?? 0 ?></p>
                    <a href="reportes/beneficiarios.php" class="btn btn-light btn-sm">
                        <i class="fas fa-download me-1"></i>Exportar
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-hands-helping me-2"></i>Voluntarios</h5>
                    <p class="card-text">Total: <?= $voluntarioStats['total'] ?? 0 ?></p>
                    <p class="card-text">Activos: <?= $voluntarioStats['activos'] ?? 0 ?></p>
                    <a href="reportes/voluntarios.php" class="btn btn-light btn-sm">
                        <i class="fas fa-download me-1"></i>Exportar
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-donate me-2"></i>Donaciones</h5>
                    <p class="card-text">Total: <?= $moneda . number_format($donacionStats['total_recibidas'] ?? 0, 0) ?></p>
                    <p class="card-text">Pendientes: <?= $moneda . number_format($donacionStats['total_pendientes'] ?? 0, 0) ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-coins me-2"></i>Finanzas <?= $año ?></h5>
                    <p class="card-text">Ingresos: <?= $moneda . number_format($finanzasTotales['ingreso'] ?? 0, 0) ?></p>
                    <p class="card-text">Gastos: <?= $moneda . number_format($finanzasTotales['gasto'] ?? 0, 0) ?></p>
                    <a href="reportes/finanzas.php?año=<?= $año ?>" class="btn btn-light btn-sm">
                        <i class="fas fa-download me-1"></i>Exportar
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Distribución por Tipo de Beneficiario</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($beneficiarioStats['por_tipo'])): ?>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th class="text-end">Cantidad</th>
                                    <th class="text-end">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($beneficiarioStats['por_tipo'] as $tipo): ?>
                                    <tr>
                                        <td><?= ucfirst($tipo['tipo_beneficiario']) ?></td>
                                        <td class="text-end"><?= $tipo['total'] ?></td>
                                        <td class="text-end"><?= round(($tipo['total'] / max(1, $beneficiarioStats['total'])) * 100, 1) ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted text-center">No hay datos</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Inventario</h5>
                </div>
                <div class="card-body">
                    <a href="reportes/inventario.php" class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>Exportar Inventario Completo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
