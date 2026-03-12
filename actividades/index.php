<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_actividades')) { redirect('index.php'); }

$model = new Actividad();
$actividades = $model->getAll($_GET['estado'] ?? null);
$proyectos = (new Proyecto())->getAll('activo');

$title = 'Actividades - ONG Gestión';
$pageTitle = 'Gestión de Actividades';

$estados = ['programada', 'en_progreso', 'completada', 'cancelada'];

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Administra las actividades de la organización</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reportes/actividades.php?format=pdf') ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('reportes/actividades.php?format=excel') ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Excel
        </a>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nueva Actividad
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary-subtle text-primary me-3">
                    <i class="fas fa-tasks"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count($actividades) ?></div>
                    <small class="text-muted">Total Actividades</small>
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
                    <div class="h4 mb-0"><?= count(array_filter($actividades, fn($a) => $a['estado'] === 'programada')) ?></div>
                    <small class="text-muted">Programadas</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-info-subtle text-info me-3">
                    <i class="fas fa-spinner"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($actividades, fn($a) => $a['estado'] === 'en_progreso')) ?></div>
                    <small class="text-muted">En Progreso</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($actividades, fn($a) => $a['estado'] === 'completada')) ?></div>
                    <small class="text-muted">Completadas</small>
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
                <select name="estado" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los estados</option>
                    <?php foreach ($estados as $estado): ?>
                        <option value="<?= $estado ?>" <?= ($_GET['estado'] ?? '') == $estado ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $estado)) ?></option>
                    <?php endforeach; ?>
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
        <h5 class="mb-0"><i class="fas fa-tasks me-2 text-primary"></i>Lista de Actividades</h5>
        <span class="badge bg-primary"><?= count($actividades) ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($actividades)): ?>
            <div class="table-responsive">
                <table id="actividadesTable" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Proyecto</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Lugar</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($actividades as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($a['nombre']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($a['proyecto_nombre'] ?? 'Sin proyecto') ?></td>
                            <td><?= date('d/m/Y', strtotime($a['fecha'])) ?></td>
                            <td><?= $a['hora'] ?? 'N/A' ?></td>
                            <td><?= htmlspecialchars($a['lugar'] ?? 'N/A') ?></td>
                            <td><span class="badge bg-info"><?= $a['tipo'] ?? 'General' ?></span></td>
                            <td>
                                <?php 
                                $badgeClass = [
                                    'programada' => 'primary', 
                                    'en_progreso' => 'warning', 
                                    'completada' => 'success',
                                    'cancelada' => 'secondary'
                                ][$a['estado']] ?? 'secondary'; 
                                ?>
                                <span class="badge bg-<?= $badgeClass ?>"><?= str_replace('_', ' ', $a['estado']) ?></span>
                            </td>
                            <td>
                                <div class="table-action">
                                    <button class="btn btn-sm btn-outline-primary action-btn" onclick="viewActividad(<?= $a['id'] ?>)" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="editar.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-warning action-btn" title="Editar">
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
                <i class="fas fa-tasks"></i>
                <p>No hay actividades registradas</p>
                <a href="crear.php" class="btn btn-primary">Agregar Actividad</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-tasks me-2"></i>Detalles de la Actividad</h5>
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
    initDataTable('actividadesTable', {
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

function viewActividad(id) {
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    modal.show();
    
    fetch('<?= base_url("actividades/detalle.php") ?>?id=' + id)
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
