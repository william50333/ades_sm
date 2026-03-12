<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_inventario')) { redirect('index.php'); }

$model = new Inventario();
$items = $model->getAll($_GET);
$stats = $model->getEstadisticas();
$categorias = (new CategoriaInventario())->all();

$title = 'Inventario - ONG Gestión';
$pageTitle = 'Gestión de Inventario';
$moneda = config('simbolo_moneda', '$');

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Administra los items del inventario</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reportes/inventario.php?format=pdf') ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('reportes/inventario.php?format=excel') ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-2"></i>Excel
        </a>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Item
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary-subtle text-primary me-3">
                    <i class="fas fa-boxes"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $stats['total_items'] ?? 0 ?></div>
                    <small class="text-muted">Total Items</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= $moneda . number_format($stats['total_valor'] ?? 0, 0) ?></div>
                    <small class="text-muted">Valor Total</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-warning-subtle text-warning me-3">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($items, fn($i) => $i['cantidad_actual'] <= $i['cantidad_minima'])) ?></div>
                    <small class="text-muted">Stock Bajo</small>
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
                    <div class="h4 mb-0"><?= count(array_filter($items, fn($i) => $i['estado'] === 'disponible')) ?></div>
                    <small class="text-muted">Disponibles</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Búsqueda</label>
                <input type="text" name="busqueda" class="form-control" placeholder="Buscar..." value="<?= $_GET['busqueda'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Categoría</label>
                <select name="categoria_id" class="form-select">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($_GET['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="disponible" <?= ($_GET['estado'] ?? '') == 'disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="en_uso" <?= ($_GET['estado'] ?? '') == 'en_uso' ? 'selected' : '' ?>>En Uso</option>
                    <option value="dañado" <?= ($_GET['estado'] ?? '') == 'dañado' ? 'selected' : '' ?>>Dañado</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i> Filtrar</button>
                <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-undo me-1"></i> Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-boxes me-2 text-primary"></i>Inventario</h5>
        <span class="badge bg-primary"><?= count($items) ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($items)): ?>
            <div class="table-responsive">
                <table id="inventarioTable" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th class="text-end">Cantidad</th>
                            <th class="text-end">Mínima</th>
                            <th>Ubicación</th>
                            <th class="text-end">Costo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $i): 
                            $stockBajo = $i['cantidad_actual'] <= $i['cantidad_minima'];
                        ?>
                        <tr class="<?= $stockBajo ? 'table-warning' : '' ?>">
                            <td><?= htmlspecialchars($i['codigo']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($i['nombre']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($i['categoria_nombre']) ?></td>
                            <td class="text-end">
                                <?php if ($stockBajo): ?>
                                <span class="text-danger fw-bold"><?= $i['cantidad_actual'] ?></span>
                                <i class="fas fa-exclamation-circle text-danger ms-1" title="Stock bajo"></i>
                                <?php else: ?>
                                <?= $i['cantidad_actual'] ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-end"><?= $i['cantidad_minima'] ?></td>
                            <td><?= htmlspecialchars($i['ubicacion']) ?></td>
                            <td class="text-end"><?= $moneda . number_format($i['costo_unitario'], 0) ?></td>
                            <td>
                                <span class="badge bg-<?= $i['estado'] == 'disponible' ? 'success' : ($i['estado'] == 'dañado' ? 'danger' : 'warning') ?>">
                                    <?= $i['estado'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-action">
                                    <button class="btn btn-sm btn-outline-primary action-btn" onclick="viewItem(<?= $i['id'] ?>)" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="editar.php?id=<?= $i['id'] ?>" class="btn btn-sm btn-outline-warning action-btn" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="movimiento.php?id=<?= $i['id'] ?>" class="btn btn-sm btn-outline-info action-btn" title="Movimiento">
                                        <i class="fas fa-exchange-alt"></i>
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
                <i class="fas fa-boxes"></i>
                <p>No hay items en inventario</p>
                <a href="crear.php" class="btn btn-primary">Agregar Item</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-box me-2"></i>Detalles del Item</h5>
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
    initDataTable('inventarioTable', {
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

function viewItem(id) {
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    modal.show();
    
    fetch('<?= base_url("inventario/detalle.php") ?>?id=' + id)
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
