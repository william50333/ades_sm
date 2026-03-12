<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_donaciones')) { redirect('index.php'); }

$model = new Donacion();
$donaciones = $model->getAll($_GET['estado'] ?? null);
$stats = $model->getEstadisticas();
$donantes = (new Donante())->getAll(1);
$proyectos = (new Proyecto())->getAll('activo');
$programas = (new Programa())->all();

$title = 'Donaciones - ONG Gestión';
$pageTitle = 'Gestión de Donaciones';
$moneda = config('simbolo_moneda', '$');

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Administra las donaciones recibidas</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reportes/donaciones.php?format=pdf') ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('reportes/donaciones.php?format=excel') ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Excel
        </a>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nueva Donación
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $moneda . number_format($stats['total_recibidas'] ?? 0, 0) ?></div>
                    <small class="text-muted">Total Recibidas</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-warning-subtle text-warning me-3">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $moneda . number_format($stats['total_pendientes'] ?? 0, 0) ?></div>
                    <small class="text-muted">Pendientes</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-info-subtle text-info me-3">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count($donaciones) ?></div>
                    <small class="text-muted">Total Donaciones</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary-subtle text-primary me-3">
                    <i class="fas fa-calendar"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($donaciones, fn($d) => date('m') == date('m', strtotime($d['fecha'])) && date('Y') == date('Y', strtotime($d['fecha'])))) ?></div>
                    <small class="text-muted">Este Mes</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="confirmada" <?= ($_GET['estado'] ?? '') == 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                    <option value="pendiente" <?= ($_GET['estado'] ?? '') == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="cancelada" <?= ($_GET['estado'] ?? '') == 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="monetaria" <?= ($_GET['tipo'] ?? '') == 'monetaria' ? 'selected' : '' ?>>Monetaria</option>
                    <option value="especie" <?= ($_GET['tipo'] ?? '') == 'especie' ? 'selected' : '' ?>>Especie</option>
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
        <h5 class="mb-0"><i class="fas fa-donate me-2 text-primary"></i>Lista de Donaciones</h5>
        <span class="badge bg-primary"><?= count($donaciones) ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($donaciones)): ?>
            <div class="table-responsive">
                <table id="donacionesTable" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Donante</th>
                            <th>Tipo</th>
                            <th>Monto</th>
                            <th>Método</th>
                            <th>Proyecto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donaciones as $d): ?>
                        <tr>
                            <td><?= $d['id'] ?></td>
                            <td><?= date('d/m/Y', strtotime($d['fecha'])) ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($d['donante_nombre'] ?? 'Anónimo') ?></div>
                            </td>
                            <td><span class="badge bg-info"><?= $d['tipo'] ?></span></td>
                            <td class="text-success fw-semibold"><?= $moneda . number_format($d['monto'], 0) ?></td>
                            <td><?= $d['metodo_pago'] ?? 'N/A' ?></td>
                            <td><?= htmlspecialchars($d['proyecto_nombre'] ?: $d['programa_nombre'] ?? '-') ?></td>
                            <td>
                                <?php 
                                $badgeClass = [
                                    'confirmada' => 'success', 
                                    'pendiente' => 'warning', 
                                    'cancelada' => 'secondary'
                                ][$d['estado']] ?? 'secondary'; 
                                ?>
                                <span class="badge bg-<?= $badgeClass ?>"><?= $d['estado'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-donate"></i>
                <p>No hay donaciones registradas</p>
                <a href="crear.php" class="btn btn-primary">Agregar Donación</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    initDataTable('donacionesTable', {
        columnDefs: [
            { responsivePriority: 1, targets: 1 },
            { responsivePriority: 2, targets: 3 }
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
