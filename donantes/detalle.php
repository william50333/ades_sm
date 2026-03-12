<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM donantes WHERE id = ?");
$stmt->execute([$id]);
$donante = $stmt->fetch();

if (!$donante) {
    echo '<div class="alert alert-danger">Donante no encontrado</div>';
    exit;
}

$stmt = $db->prepare("SELECT COALESCE(SUM(monto), 0) as total FROM donaciones WHERE donante_id = ? AND estado = 'confirmada'");
$stmt->execute([$id]);
$totalDonado = $stmt->fetch()['total'];
?>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Tipo de Donante</div>
            <div class="detail-value"><span class="badge bg-info"><?= ucfirst($donante['tipo_donante']) ?></span></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Estado</div>
            <div class="detail-value">
                <span class="badge bg-<?= $donante['activo'] ? 'success' : 'secondary' ?>"><?= $donante['activo'] ? 'Activo' : 'Inactivo' ?></span>
            </div>
        </div>
    </div>
    <?php if ($donante['tipo_donante'] === 'individual'): ?>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Nombres</div>
            <div class="detail-value"><?= htmlspecialchars($donante['nombres'] ?? '') ?></div>
        </div>
    </div>
    <?php else: ?>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Razón Social</div>
            <div class="detail-value h5"><?= htmlspecialchars($donante['razon_social']) ?></div>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">NIT</div>
            <div class="detail-value"><?= htmlspecialchars($donante['nit']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Email</div>
            <div class="detail-value"><?= htmlspecialchars($donante['email']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Teléfono</div>
            <div class="detail-value"><?= htmlspecialchars($donante['telefono']) ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Dirección</div>
            <div class="detail-value"><?= htmlspecialchars($donante['direccion'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Ciudad</div>
            <div class="detail-value"><?= htmlspecialchars($donante['ciudad'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">País</div>
            <div class="detail-value"><?= htmlspecialchars($donante['pais'] ?? 'Colombia') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Frecuencia de Donación</div>
            <div class="detail-value"><span class="badge bg-secondary"><?= ucfirst($donante['frecuencia_donacion']) ?></span></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Persona de Contacto</div>
            <div class="detail-value"><?= htmlspecialchars($donante['contacto_nombre'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Email de Contacto</div>
            <div class="detail-value"><?= htmlspecialchars($donante['contacto_email'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Total Donado</div>
            <div class="detail-value h5 text-success"><?= config('simbolo_moneda', '$') . number_format($totalDonado, 2) ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Observaciones</div>
            <div class="detail-value"><?= htmlspecialchars($donante['observaciones'] ?? 'Sin observaciones') ?></div>
        </div>
    </div>
</div>
