<?php
require_once dirname(dirname(__FILE__)) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_proyectos')) { redirect('index.php'); }

$model = new Proyecto();
$proyectos = $model->getAll($_GET['estado'] ?? null);
$personas = (new Persona())->getActivas();

$db = Database::getInstance()->getConnection();

$proyectosConAvance = [];
foreach ($proyectos as $p) {
    $stmt = $db->prepare("SELECT 
        COUNT(*) as total_actividades,
        SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as actividades_completadas,
        COALESCE(SUM(costo), 0) as costo_total
        FROM actividades WHERE proyecto_id = ?");
    $stmt->execute([$p['id']]);
    $avanceData = $stmt->fetch();
    $p['total_actividades'] = $avanceData['total_actividades'];
    $p['actividades_completadas'] = $avanceData['actividades_completadas'];
    $p['costo_total'] = floatval($avanceData['costo_total']);
    $p['avance_tecnico'] = $avanceData['total_actividades'] > 0 
        ? round(($avanceData['actividades_completadas'] / $avanceData['total_actividades']) * 100) 
        : 0;
    $proyectosConAvance[] = $p;
}

$title = 'Proyectos - ONG Gestión';
$pageTitle = 'Gestión de Proyectos';

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Administra los proyectos de la organización</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reportes/proyectos.php?format=pdf') ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('reportes/proyectos.php?format=excel') ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Excel
        </a>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Proyecto
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($proyectos, fn($p) => $p['estado'] === 'activo')) ?></div>
                    <small class="text-muted">Activos</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-secondary-subtle text-secondary me-3">
                    <i class="fas fa-pause-circle"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($proyectos, fn($p) => $p['estado'] === 'planificacion')) ?></div>
                    <small class="text-muted">En Planificación</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-info-subtle text-info me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($proyectos, fn($p) => $p['estado'] === 'completado')) ?></div>
                    <small class="text-muted">Completados</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary-subtle text-primary me-3">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count($proyectos) ?></div>
                    <small class="text-muted">Total</small>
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
                        <option value="<?= $estado ?>" <?= ($_GET['estado'] ?? '') == $estado ? 'selected' : '' ?>><?= ucfirst($estado) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Año de Inicio</label>
                <select name="año" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los años</option>
                    <?php 
                    $años = array_unique(array_filter(array_map(fn($p) => date('Y', strtotime($p['fecha_inicio'])), $proyectos)));
                    foreach ($años as $año): 
                    ?>
                        <option value="<?= $año ?>" <?= ($_GET['año'] ?? '') == $año ? 'selected' : '' ?>><?= $año ?></option>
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
        <h5 class="mb-0"><i class="fas fa-project-diagram me-2 text-primary"></i>Lista de Proyectos</h5>
        <span class="badge bg-primary"><?= count($proyectos) ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($proyectos)): ?>
            <div class="table-responsive">
                <table id="proyectosTable" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Presupuesto</th>
                            <th>Invertido</th>
                            <th>Fondos</th>
                            <th>Avance</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proyectosConAvance as $p): 
                            $presupuesto = floatval($p['presupuesto']);
                            $fondos = floatval($p['fondos']);
                            $costoTotal = floatval($p['costo_total']);
                            $avanceFinanciero = $presupuesto > 0 ? min(100, round(($fondos / $presupuesto) * 100)) : 0;
                            $avanceTecnico = floatval($p['avance_tecnico']);
                        ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($p['nombre']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars(substr($p['descripcion'] ?? '', 0, 50)) ?>...</small>
                            </td>
                            <td><?= config('simbolo_moneda', '$') . number_format($p['presupuesto'], 0) ?></td>
                            <td class="text-success"><?= config('simbolo_moneda', '$') . number_format($costoTotal, 0) ?></td>
                            <td><?= config('simbolo_moneda', '$') . number_format($p['fondos'], 0) ?></td>
                            <td>
                                <div class="mb-2">
                                    <small class="text-muted d-block">Financiero: <?= $avanceFinanciero ?>%</small>
                                    <div class="progress" style="height: 4px;">
                                        <div class="progress-bar bg-success" style="width: <?= $avanceFinanciero ?>%"></div>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Técnico: <?= $avanceTecnico ?>%</small>
                                    <div class="progress" style="height: 4px;">
                                        <div class="progress-bar bg-<?= $avanceTecnico >= 100 ? 'success' : ($avanceTecnico >= 50 ? 'info' : 'warning') ?>" style="width: <?= min(100, $avanceTecnico) ?>%"></div>
                                    </div>
                                </div>
                                <small class="text-muted"><?= $p['actividades_completadas'] ?? 0 ?>/<?= $p['total_actividades'] ?? 0 ?> actividades</small>
                            </td>
                            <td><?= date('d/m/Y', strtotime($p['fecha_inicio'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($p['fecha_fin'])) ?></td>
                            <td>
                                <?php 
                                $badgeClass = [
                                    'planificacion' => 'secondary', 
                                    'activo' => 'success', 
                                    'pausado' => 'warning', 
                                    'completado' => 'info',
                                    'cancelado' => 'danger'
                                ][$p['estado']] ?? 'secondary'; 
                                ?>
                                <span class="badge bg-<?= $badgeClass ?>"><?= $p['estado'] ?></span>
                            </td>
                            <td>
                                <div class="table-action">
                                    <button class="btn btn-sm btn-outline-primary action-btn" onclick="viewProyecto(<?= $p['id'] ?>)" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="<?= base_url('reportes/proyecto_individual.php?id=' . $p['id'] . '&format=pdf') ?>" class="btn btn-sm btn-outline-danger action-btn" title="Descargar PDF" target="_blank">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <a href="<?= base_url('reportes/proyecto_individual.php?id=' . $p['id'] . '&format=excel') ?>" class="btn btn-sm btn-outline-success action-btn" title="Descargar Excel">
                                        <i class="fas fa-file-excel"></i>
                                    </a>
                                    <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning action-btn" title="Editar">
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
                <i class="fas fa-project-diagram"></i>
                <p>No hay proyectos registrados</p>
                <a href="crear.php" class="btn btn-primary">Agregar Proyecto</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-project-diagram me-2"></i>Detalles del Proyecto</h5>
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
    initDataTable('proyectosTable', {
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
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> Imprimir',
                className: 'btn-secondary'
            }
        ]
    });
});

function viewProyecto(id) {
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    modal.show();
    
    fetch('<?= base_url("proyectos/detalle.php") ?>?id=' + id)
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
include dirname(dirname(__FILE__)) . '/app/Views/layout.php';
