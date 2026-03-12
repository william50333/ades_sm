<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_donantes')) { redirect('index.php'); }

$model = new Donante();
$donantes = $model->getAll($_GET['activo'] ?? null);
$stats = $model->getEstadisticas();

$title = 'Donantes - ONG Gestión';
$pageTitle = 'Gestión de Donantes';

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Administra la información de los donors</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reportes/donantes.php?format=pdf') ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('reportes/donantes.php?format=excel') ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Excel
        </a>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Donante
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary-subtle text-primary me-3">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $stats['total'] ?? 0 ?></div>
                    <small class="text-muted">Total Donantes</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $stats['activos'] ?? 0 ?></div>
                    <small class="text-muted">Activos</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-info-subtle text-info me-3">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($donantes, fn($d) => $d['tipo_donante'] === 'empresa')) ?></div>
                    <small class="text-muted">Empresas</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-warning-subtle text-warning me-3">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($donantes, fn($d) => $d['tipo_donante'] === 'individual')) ?></div>
                    <small class="text-muted">Individuales</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="activo" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="1" <?= ($_GET['activo'] ?? '') == '1' ? 'selected' : '' ?>>Activos</option>
                    <option value="0" <?= ($_GET['activo'] ?? '') == '0' ? 'selected' : '' ?>>Inactivos</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los tipos</option>
                    <option value="individual" <?= ($_GET['tipo'] ?? '') == 'individual' ? 'selected' : '' ?>>Individual</option>
                    <option value="empresa" <?= ($_GET['tipo'] ?? '') == 'empresa' ? 'selected' : '' ?>>Empresa</option>
                    <option value="ong" <?= ($_GET['tipo'] ?? '') == 'ong' ? 'selected' : '' ?>>ONG</option>
                    <option value="gobierno" <?= ($_GET['tipo'] ?? '') == 'gobierno' ? 'selected' : '' ?>>Gobierno</option>
                </select>
            </div>
            <div class="col-md-4">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-undo me-2"></i>Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-hand-holding-heart me-2 text-primary"></i>Lista de Donantes</h5>
        <span class="badge bg-primary"><?= count($donantes) ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($donantes)): ?>
            <div class="table-responsive">
                <table id="donantesTable" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tipo</th>
                            <th>Nombre/Razón Social</th>
                            <th>NIT</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                            <th>Frecuencia</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donantes as $d): ?>
                        <tr>
                            <td><?= $d['id'] ?></td>
                            <td><span class="badge bg-info"><?= $d['tipo_donante'] ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($d['nombres'] ?: $d['razon_social']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($d['nit']) ?></td>
                            <td><?= htmlspecialchars($d['email']) ?></td>
                            <td><?= htmlspecialchars($d['telefono']) ?></td>
                            <td><?= htmlspecialchars($d['ciudad'] ?? 'N/A') ?></td>
                            <td><span class="badge bg-secondary"><?= $d['frecuencia_donacion'] ?></span></td>
                            <td>
                                <span class="badge bg-<?= $d['activo'] ? 'success' : 'secondary' ?>"><?= $d['activo'] ? 'Activo' : 'Inactivo' ?></span>
                            </td>
                            <td>
                                <div class="table-action">
                                    <button class="btn btn-sm btn-outline-primary action-btn" onclick="viewDonante(<?= $d['id'] ?>)" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="editar.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-warning action-btn" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-hand-holding-heart"></i>
                <p>No hay donantes registrados</p>
                <a href="crear.php" class="btn btn-primary">Agregar Donante</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user me-2"></i>Detalles del Donante</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detalleContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <a href="#" id="editLink" class="btn btn-warning"><i class="fas fa-edit me-2"></i>Editar</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    initDataTable('donantesTable', {
        columnDefs: [
            { responsivePriority: 1, targets: 1 },
            { responsivePriority: 2, targets: -1 }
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

function viewDonante(id) {
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    modal.show();
    
    fetch('<?= base_url("donantes/detalle.php") ?>?id=' + id)
        .then(response => response.text())
        .then(html => {
            document.getElementById('detalleContent').innerHTML = html;
            document.getElementById('editLink').href = 'editar.php?id=' + id;
        })
        .catch(error => {
            document.getElementById('detalleContent').innerHTML = '<p class="text-danger">Error al cargar los detalles</p>';
        });
}
</script>

<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
