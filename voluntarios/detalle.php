<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM voluntarios WHERE id = ?");
$stmt->execute([$id]);
$voluntario = $stmt->fetch();

if (!$voluntario) {
    echo '<div class="alert alert-danger">Voluntario no encontrado</div>';
    exit;
}

$stmt = $db->prepare("SELECT SUM(horas) as total_horas, COUNT(*) as num_registros FROM horas_voluntarios WHERE voluntario_id = ?");
$stmt->execute([$id]);
$horas = $stmt->fetch();
?>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Nombres</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['nombres']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Apellidos</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['apellidos']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Tipo de Documento</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['tipo_documento']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Número de Documento</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['numero_documento']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Email</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['email']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Teléfono</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['telefono']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Profesión</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['profesion'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Horas por Mes</div>
            <div class="detail-value"><span class="badge bg-info"><?= $voluntario['horas_mes'] ?> horas</span></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Estado</div>
            <div class="detail-value">
                <span class="badge bg-<?= $voluntario['estado'] == 'activo' ? 'success' : 'secondary' ?>"><?= $voluntario['estado'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Fecha de Ingreso</div>
            <div class="detail-value"><?= date('d/m/Y', strtotime($voluntario['fecha_ingreso'])) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Horas Totales Registradas</div>
            <div class="detail-value"><span class="badge bg-primary"><?= $horas['total_horas'] ?? 0 ?> horas</span></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Total Registros</div>
            <div class="detail-value"><?= $horas['num_registros'] ?? 0 ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Disponibilidad</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['disponibilidad'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Habilidades</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['habilidades'] ?? 'No especificadas') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Observaciones</div>
            <div class="detail-value"><?= htmlspecialchars($voluntario['observaciones'] ?? 'Sin observaciones') ?></div>
        </div>
    </div>
</div>
