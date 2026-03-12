<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_finanzas')) { redirect('index.php'); }

$año = $_GET['año'] ?? date('Y');
$model = new Transaccion();
$transacciones = $model->getAll(['fecha_inicio' => "{$año}-01-01", 'fecha_fin' => "{$año}-12-31"]);
$totales = $model->getTotales($año);
$categoriasIngreso = (new CategoriaContable())->getByTipo('ingreso');
$categoriasGasto = (new CategoriaContable())->getByTipo('gasto');
$proyectos = (new Proyecto())->getAll('activo');

$title = 'Finanzas - ONG Gestión';
$pageTitle = 'Gestión Financiera';
$moneda = config('simbolo_moneda', '$');

$gastosCategoria = $model->getGastosPorCategoria($año);
$ingresosCategoria = $model->getIngresosPorCategoria($año);

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Administra las transacciones financieras</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reportes/finanzas.php?format=pdf&año=' . $año) ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('reportes/finanzas.php?format=excel&año=' . $año) ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Excel
        </a>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nueva Transacción
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $moneda . number_format($totales['ingreso'], 0) ?></div>
                    <small class="text-muted">Ingresos <?= $año ?></small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-danger-subtle text-danger me-3">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $moneda . number_format($totales['gasto'], 0) ?></div>
                    <small class="text-muted">Gastos <?= $año ?></small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-<?= $totales['balance'] >= 0 ? 'success' : 'danger' ?>-subtle text-<?= $totales['balance'] >= 0 ? 'success' : 'danger' ?> me-3">
                    <i class="fas fa-scale-balanced"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $moneda . number_format($totales['balance'], 0) ?></div>
                    <small class="text-muted">Balance <?= $año ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Gastos por Categoría</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($gastosCategoria)): ?>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gastosCategoria as $g): ?>
                            <tr>
                                <td><?= htmlspecialchars($g['nombre']) ?></td>
                                <td class="text-end"><?= $moneda . number_format($g['total'], 0) ?></td>
                                <td class="text-end"><?= round(($g['total'] / max(1, $totales['gasto'])) * 100, 1) ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted text-center">No hay gastos registrados</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Ingresos por Categoría</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($ingresosCategoria)): ?>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ingresosCategoria as $i): ?>
                            <tr>
                                <td><?= htmlspecialchars($i['nombre']) ?></td>
                                <td class="text-end"><?= $moneda . number_format($i['total'], 0) ?></td>
                                <td class="text-end"><?= round(($i['total'] / max(1, $totales['ingreso'])) * 100, 1) ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted text-center">No hay ingresos registrados</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Año</label>
                <select name="año" class="form-select" onchange="this.form.submit()">
                    <?php for($i = date('Y'); $i >= date('Y')-5; $i--): ?>
                    <option value="<?= $i ?>" <?= $año == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="ingreso" <?= ($_GET['tipo'] ?? '') == 'ingreso' ? 'selected' : '' ?>>Ingreso</option>
                    <option value="gasto" <?= ($_GET['tipo'] ?? '') == 'gasto' ? 'selected' : '' ?>>Gasto</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="aprobado" <?= ($_GET['estado'] ?? '') == 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
                    <option value="pendiente" <?= ($_GET['estado'] ?? '') == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                </select>
            </div>
            <div class="col-md-3">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-undo me-2"></i>Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2 text-primary"></i>Transacciones</h5>
        <span class="badge bg-primary"><?= count($transacciones) ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($transacciones)): ?>
            <div class="table-responsive">
                <table id="transaccionesTable" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Categoría</th>
                            <th>Descripción</th>
                            <th class="text-end">Monto</th>
                            <th>Proyecto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transacciones as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= date('d/m/Y', strtotime($t['fecha'])) ?></td>
                            <td>
                                <span class="badge bg-<?= $t['tipo'] == 'ingreso' ? 'success' : 'danger' ?>"><?= $t['tipo'] ?></span>
                            </td>
                            <td><?= htmlspecialchars($t['categoria_nombre']) ?></td>
                            <td><?= htmlspecialchars($t['descripcion']) ?></td>
                            <td class="text-end <?= $t['tipo'] == 'ingreso' ? 'text-success' : 'text-danger' ?> fw-semibold">
                                <?= $moneda . number_format($t['monto'], 0) ?>
                            </td>
                            <td><?= htmlspecialchars($t['proyecto_nombre'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-<?= $t['estado'] == 'aprobado' ? 'success' : ($t['estado'] == 'pendiente' ? 'warning' : 'secondary') ?>">
                                    <?= $t['estado'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-coins"></i>
                <p>No hay transacciones registradas</p>
                <a href="crear.php" class="btn btn-primary">Agregar Transacción</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    initDataTable('transaccionesTable', {
        columnDefs: [
            { responsivePriority: 1, targets: 1 },
            { responsivePriority: 2, targets: 4 }
        ],
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn-success'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn-danger'
            }
        ]
    });
});
</script>

<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
