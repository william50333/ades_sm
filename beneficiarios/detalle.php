<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT b.*, prog.nombre as programa_nombre 
                      FROM beneficiarios b 
                      LEFT JOIN programas prog ON b.programa_id = prog.id 
                      WHERE b.id = ?");
$stmt->execute([$id]);
$beneficiario = $stmt->fetch();

if (!$beneficiario) {
    echo '<div class="alert alert-danger">Beneficiario no encontrado</div>';
    exit;
}
?>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Nombres</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['nombres']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Apellidos</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['apellidos']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Tipo de Documento</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['tipo_documento']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Número de Documento</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['numero_documento']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Fecha de Nacimiento</div>
            <div class="detail-value"><?= $beneficiario['fecha_nacimiento'] ? date('d/m/Y', strtotime($beneficiario['fecha_nacimiento'])) : 'No especificada' ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Género</div>
            <div class="detail-value"><?= ucfirst($beneficiario['genero'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Teléfono</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['telefono'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Email</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['email'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Dirección</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['direccion'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Ciudad</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['ciudad']) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">País</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['pais'] ?? 'Colombia') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Tipo de Beneficiario</div>
            <div class="detail-value"><span class="badge bg-info"><?= htmlspecialchars($beneficiario['tipo_beneficiario']) ?></span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Programa</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['programa_nombre'] ?? 'Sin programa') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Estado</div>
            <div class="detail-value">
                <?php 
                $badgeClass = ['activo' => 'success', 'inactivo' => 'warning', 'egresado' => 'secondary'][$beneficiario['estado']] ?? 'secondary';
                ?>
                <span class="badge bg-<?= $badgeClass ?>"><?= $beneficiario['estado'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Fecha de Ingreso</div>
            <div class="detail-value"><?= date('d/m/Y', strtotime($beneficiario['fecha_ingreso'])) ?></div>
        </div>
    </div>
    <?php if ($beneficiario['fecha_egreso']): ?>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Fecha de Egreso</div>
            <div class="detail-value"><?= date('d/m/Y', strtotime($beneficiario['fecha_egreso'])) ?></div>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Observaciones</div>
            <div class="detail-value"><?= htmlspecialchars($beneficiario['observaciones'] ?? 'Sin observaciones') ?></div>
        </div>
    </div>
</div>
