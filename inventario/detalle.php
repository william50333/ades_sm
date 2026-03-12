<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT i.*, ci.nombre as categoria_nombre 
                      FROM inventario i
                      LEFT JOIN categorias_inventario ci ON i.categoria_id = ci.id
                      WHERE i.id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    echo '<div class="alert alert-danger">Item no encontrado</div>';
    exit;
}

$stmt = $db->prepare("SELECT * FROM movimientos_inventario WHERE item_id = ? ORDER BY fecha DESC LIMIT 10");
$stmt->execute([$id]);
$movimientos = $stmt->fetchAll();

$moneda = config('simbolo_moneda', '$');
?>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Código</div>
            <div class="detail-value"><?= htmlspecialchars($item['codigo']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Nombre</div>
            <div class="detail-value h5"><?= htmlspecialchars($item['nombre']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Categoría</div>
            <div class="detail-value"><?= htmlspecialchars($item['categoria_nombre'] ?? 'Sin categoría') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Estado</div>
            <div class="detail-value">
                <span class="badge bg-<?= $item['estado'] == 'disponible' ? 'success' : ($item['estado'] == 'dañado' ? 'danger' : 'warning') ?>">
                    <?= $item['estado'] ?>
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Cantidad Actual</div>
            <div class="detail-value"><?= $item['cantidad_actual'] ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Cantidad Mínima</div>
            <div class="detail-value"><?= $item['cantidad_minima'] ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Costo Unitario</div>
            <div class="detail-value"><?= $moneda . number_format($item['costo_unitario'], 2) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Ubicación</div>
            <div class="detail-value"><?= htmlspecialchars($item['ubicacion'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Valor Total</div>
            <div class="detail-value h5 text-success"><?= $moneda . number_format($item['cantidad_actual'] * $item['costo_unitario'], 2) ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Descripción</div>
            <div class="detail-value"><?= htmlspecialchars($item['descripcion'] ?? 'Sin descripción') ?></div>
        </div>
    </div>
    
    <?php if (!empty($movimientos)): ?>
    <div class="col-md-12 mt-3">
        <h6>Últimos Movimientos</h6>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Notas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movimientos as $m): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($m['fecha'])) ?></td>
                    <td>
                        <span class="badge bg-<?= $m['tipo_movimiento'] == 'entrada' ? 'success' : 'danger' ?>">
                            <?= $m['tipo_movimiento'] ?>
                        </span>
                    </td>
                    <td><?= $m['cantidad'] ?></td>
                    <td><?= htmlspecialchars($m['notas'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
