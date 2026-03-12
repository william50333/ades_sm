<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM eventos WHERE id = ?");
$stmt->execute([$id]);
$evento = $stmt->fetch();

if (!$evento) {
    echo '<div class="alert alert-danger">Evento no encontrado</div>';
    exit;
}
?>

<div class="row">
    <div class="col-md-8">
        <div class="mb-3">
            <div class="detail-label">Título</div>
            <div class="detail-value h5"><?= htmlspecialchars($evento['titulo']) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Tipo</div>
            <div class="detail-value">
                <span class="badge" style="background:<?= $evento['color'] ?>"><?= $evento['tipo'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Descripción</div>
            <div class="detail-value"><?= htmlspecialchars($evento['descripcion'] ?? 'Sin descripción') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Fecha de Inicio</div>
            <div class="detail-value"><?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Fecha de Fin</div>
            <div class="detail-value"><?= date('d/m/Y', strtotime($evento['fecha_fin'])) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Hora de Inicio</div>
            <div class="detail-value"><?= $evento['hora_inicio'] ?? 'No especificada' ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Hora de Fin</div>
            <div class="detail-value"><?= $evento['hora_fin'] ?? 'No especificada' ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Lugar</div>
            <div class="detail-value"><?= htmlspecialchars($evento['lugar'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Organizador</div>
            <div class="detail-value"><?= htmlspecialchars($evento['organizador'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Notas</div>
            <div class="detail-value"><?= htmlspecialchars($evento['notas'] ?? 'Sin notas') ?></div>
        </div>
    </div>
</div>
