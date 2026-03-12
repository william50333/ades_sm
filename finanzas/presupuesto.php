<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_finanzas')) { redirect('index.php'); }

$año = $_GET['año'] ?? date('Y');
$presupuestos = (new Presupuesto())->getByAño($año);
$resumen = (new Presupuesto())->getResumen($año);
$categorias = (new CategoriaContable())->all();

$title = 'Presupuestos - ONG Gestión';
$pageTitle = 'Gestión de Presupuestos';

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Presupuestos - <?= $año ?></h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoPresupuesto">
        <i class="fas fa-plus me-2"></i>Nuevo Presupuesto
    </button>
</div>

<div class="row g-4 mb-4">
    <?php foreach ($resumen as $r): ?>
    <div class="col-md-4">
        <div class="card bg-<?= $r['tipo'] == 'ingreso' ? 'success' : 'danger' ?> text-white">
            <div class="card-body">
                <h5><?= ucfirst($r['tipo']) ?>s</h5>
                <p class="mb-1">Presupuestado: $<?= number_format($r['presupuestado'], 0) ?></p>
                <p class="mb-0">Ejecutado: $<?= number_format($r['ejecutado'], 0) ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Categoría</th>
                    <th>Proyecto/Programa</th>
                    <th>Mes</th>
                    <th class="text-end">Presupuestado</th>
                    <th class="text-end">Ejecutado</th>
                    <th class="text-end">%</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($presupuestos as $p): ?>
                <?php $porcentaje = $p['monto_presupuestado'] > 0 ? ($p['monto_ejecutado'] / $p['monto_presupuestado']) * 100 : 0; ?>
                <tr>
                    <td><?= htmlspecialchars($p['categoria_nombre']) ?></td>
                    <td><?= htmlspecialchars($p['proyecto_nombre'] ?: $p['programa_nombre'] ?: '-') ?></td>
                    <td><?= $p['mes'] ? date('F', mktime(0,0,0,$p['mes'])) : 'Anual' ?></td>
                    <td class="text-end">$<?= number_format($p['monto_presupuestado'], 0) ?></td>
                    <td class="text-end">$<?= number_format($p['monto_ejecutado'], 0) ?></td>
                    <td class="text-end">
                        <span class="badge bg-<?= $porcentaje > 100 ? 'danger' : ($porcentaje > 80 ? 'warning' : 'success') ?>">
                            <?= round($porcentaje) ?>%
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($presupuestos)): ?>
                <tr><td colspan="6" class="text-center py-4 text-muted">No hay presupuestos registrados</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="nuevoPresupuesto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo Presupuesto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="crear_presupuesto.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Año *</label>
                        <select name="año" class="form-select" required>
                            <?php for($i = date('Y'); $i <= date('Y')+1; $i++): ?>
                            <option value="<?= $i ?>"><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mes</label>
                        <select name="mes" class="form-select">
                            <option value="">Anual</option>
                            <?php for($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>"><?= date('F', mktime(0,0,0,$i)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoría *</label>
                        <select name="categoria_id" class="form-select" required>
                            <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['nombre'] ?> (<?= $cat['tipo'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Monto Presupuestado *</label>
                        <input type="number" name="monto_presupuestado" class="form-control" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
