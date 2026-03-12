<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_beneficiarios')) { redirect('index.php'); }

$model = new Beneficiario();
$beneficiarios = $model->getAll($_GET['estado'] ?? null);
$programas = (new Programa())->all();
$db = Database::getInstance()->getConnection();

$title = 'Beneficiarios - ONG Gestión';
$pageTitle = 'Gestión de Beneficiarios';

$estados = ['activo', 'inactivo', 'egresado'];
$tipos = [];
$stmt = $db->query("SELECT DISTINCT tipo_beneficiario FROM beneficiarios");
$tipos = $stmt->fetchAll();

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Administra la información de los beneficiarios</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reportes/beneficiarios.php?format=pdf') ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('reportes/beneficiarios.php?format=excel') ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Excel
        </a>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Beneficiario
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($beneficiarios, fn($b) => $b['estado'] === 'activo')) ?></div>
                    <small class="text-muted">Activos</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-warning-subtle text-warning me-3">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($beneficiarios, fn($b) => $b['estado'] === 'inactivo')) ?></div>
                    <small class="text-muted">Inactivos</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-info-subtle text-info me-3">
                    <i class="fas fa-user-graduation-cap"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($beneficiarios, fn($b) => $b['estado'] === 'egresado')) ?></div>
                    <small class="text-muted">Egresados</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary-subtle text-primary me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count($beneficiarios) ?></div>
                    <small class="text-muted">Total</small>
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
                    <option value="">Todos los estados</option>
                    <?php foreach ($estados as $estado): ?>
                        <option value="<?= $estado ?>" <?= ($_GET['estado'] ?? '') == $estado ? 'selected' : '' ?>><?= ucfirst($estado) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los tipos</option>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?= $tipo['tipo_beneficiario'] ?>" <?= ($_GET['tipo'] ?? '') == $tipo['tipo_beneficiario'] ? 'selected' : '' ?>><?= ucfirst($tipo['tipo_beneficiario']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Ciudad</label>
                <select name="ciudad" class="form-select" onchange="this.form.submit()">
                    <option value="">Todas las ciudades</option>
                    <?php 
                    $ciudades = array_unique(array_filter(array_column($beneficiarios, 'ciudad')));
                    foreach ($ciudades as $ciudad): 
                    ?>
                        <option value="<?= $ciudad ?>" <?= ($_GET['ciudad'] ?? '') == $ciudad ? 'selected' : '' ?>><?= $ciudad ?></option>
                    <?php endforeach; ?>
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
        <h5 class="mb-0"><i class="fas fa-users me-2 text-primary"></i>Lista de Beneficiarios</h5>
        <span class="badge bg-primary"><?= count($beneficiarios) ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($beneficiarios)): ?>
            <div class="table-responsive">
                <table id="beneficiariosTable" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Documento</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Fecha Ingreso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($beneficiarios as $b): ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($b['nombres'] . ' ' . $b['apellidos']) ?></div>
                            </td>
                            <td><?= $b['tipo_documento'] . ' ' . $b['numero_documento'] ?></td>
                            <td><?= htmlspecialchars($b['telefono']) ?></td>
                            <td><?= htmlspecialchars($b['ciudad']) ?></td>
                            <td><span class="badge bg-info-subtle text-info"><?= $b['tipo_beneficiario'] ?></span></td>
                            <td>
                                <?php 
                                $badgeClass = [
                                    'activo' => 'success', 
                                    'inactivo' => 'warning', 
                                    'egresado' => 'secondary'
                                ][$b['estado']] ?? 'secondary'; 
                                ?>
                                <span class="badge bg-<?= $badgeClass ?>"><?= $b['estado'] ?></span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($b['fecha_ingreso'])) ?></td>
                            <td>
                                <div class="table-action">
                                    <button class="btn btn-sm btn-outline-primary action-btn" onclick="viewBeneficiario(<?= $b['id'] ?>)" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="editar.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-warning action-btn" title="Editar">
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
                <i class="fas fa-users"></i>
                <p>No hay beneficiarios registrados</p>
                <a href="crear.php" class="btn btn-primary">Agregar Beneficiario</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user me-2"></i>Detalles del Beneficiario</h5>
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
    initDataTable('beneficiariosTable', {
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

function viewBeneficiario(id) {
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    modal.show();
    
    fetch('<?= base_url("beneficiarios/detalle.php") ?>?id=' + id)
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
include dirname(__DIR__) . '/app/Views/layout.php';
