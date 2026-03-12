<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT a.*, p.nombre as proyecto_nombre 
                      FROM actividades a
                      LEFT JOIN proyectos p ON a.proyecto_id = p.id
                      WHERE a.id = ?");
$stmt->execute([$id]);
$actividad = $stmt->fetch();

if (!$actividad) {
    echo '<div class="alert alert-danger">Actividad no encontrada</div>';
    exit;
}
?>

<div class="row">
    <div class="col-md-8">
        <div class="mb-3">
            <div class="detail-label">Nombre de la Actividad</div>
            <div class="detail-value h5"><?= htmlspecialchars($actividad['nombre']) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Estado</div>
            <?php 
            $badgeClass = [
                'programada' => 'primary', 
                'en_progreso' => 'warning', 
                'completada' => 'success',
                'cancelada' => 'secondary'
            ][$actividad['estado']] ?? 'secondary';
            ?>
            <div class="detail-value"><span class="badge bg-<?= $badgeClass ?>"><?= str_replace('_', ' ', $actividad['estado']) ?></span></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Descripción</div>
            <div class="detail-value"><?= htmlspecialchars($actividad['descripcion'] ?? 'Sin descripción') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Proyecto</div>
            <div class="detail-value"><?= htmlspecialchars($actividad['proyecto_nombre'] ?? 'Sin proyecto') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Tipo</div>
            <div class="detail-value"><span class="badge bg-info"><?= $actividad['tipo'] ?? 'General' ?></span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Duración</div>
            <div class="detail-value"><?= $actividad['duracion'] ?? 'N/A' ?> horas</div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Lugar</div>
            <div class="detail-value"><?= htmlspecialchars($actividad['lugar'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Objetivos</div>
            <div class="detail-value"><?= htmlspecialchars($actividad['objetivos'] ?? 'No especificados') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Resultados</div>
            <div class="detail-value"><?= htmlspecialchars($actividad['resultados'] ?? 'No especificados') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Observaciones</div>
            <div class="detail-value"><?= htmlspecialchars($actividad['observaciones'] ?? 'Sin observaciones') ?></div>
        </div>
    </div>
</div>
