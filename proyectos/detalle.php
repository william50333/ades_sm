<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT p.*, per.nombres as responsable_nombre, per.apellidos as responsable_apellido
                      FROM proyectos p 
                      LEFT JOIN personas per ON p.responsable_id = per.id
                      WHERE p.id = ?");
$stmt->execute([$id]);
$proyecto = $stmt->fetch();

if (!$proyecto) {
    echo '<div class="alert alert-danger">Proyecto no encontrado</div>';
    exit;
}

$presupuesto = floatval($proyecto['presupuesto']);
$fondos = floatval($proyecto['fondos']);
$avanceFinanciero = $presupuesto > 0 ? min(100, round(($fondos / $presupuesto) * 100)) : 0;

$stmt = $db->prepare("SELECT 
    COUNT(*) as total_actividades,
    SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as completadas,
    SUM(CASE WHEN estado = 'en_progreso' THEN 1 ELSE 0 END) as en_progreso,
    SUM(CASE WHEN estado = 'programada' THEN 1 ELSE 0 END) as programadas,
    COALESCE(SUM(costo), 0) as costo_total
    FROM actividades WHERE proyecto_id = ?");
$stmt->execute([$id]);
$avanceData = $stmt->fetch();
$avanceTecnico = $avanceData['total_actividades'] > 0 
    ? round(($avanceData['completadas'] / $avanceData['total_actividades']) * 100) 
    : 0;
$costoActividades = floatval($avanceData['costo_total']);
$presupuestoRestante = $presupuesto - $costoActividades;
$porcentajeInvertido = $presupuesto > 0 ? min(100, round(($costoActividades / $presupuesto) * 100)) : 0;

$stmt = $db->prepare("SELECT * FROM actividades WHERE proyecto_id = ? ORDER BY fecha DESC, hora DESC");
$stmt->execute([$id]);
$actividades = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-md-8">
        <div class="mb-3">
            <div class="detail-label">Nombre del Proyecto</div>
            <div class="detail-value h5"><?= htmlspecialchars($proyecto['nombre']) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Acciones</div>
            <div class="detail-value">
                <a href="<?= base_url('reportes/proyecto_individual.php?id=' . $id . '&format=pdf') ?>" class="btn btn-sm btn-danger" target="_blank">
                    <i class="fas fa-file-pdf me-1"></i> PDF
                </a>
                <a href="<?= base_url('reportes/proyecto_individual.php?id=' . $id . '&format=excel') ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-file-excel me-1"></i> Excel
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Estado</div>
            <?php 
            $badgeClass = [
                'planificacion' => 'secondary', 
                'activo' => 'success', 
                'pausado' => 'warning', 
                'completado' => 'info',
                'cancelado' => 'danger'
            ][$proyecto['estado']] ?? 'secondary';
            ?>
            <div class="detail-value"><span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($proyecto['estado']) ?></span></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Descripción</div>
            <div class="detail-value"><?= htmlspecialchars($proyecto['descripcion'] ?? 'Sin descripción') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Presupuesto</div>
            <div class="detail-value"><?= config('simbolo_moneda', '$') . number_format($proyecto['presupuesto'], 2) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Invertido en Actividades</div>
            <div class="detail-value text-success"><?= config('simbolo_moneda', '$') . number_format($costoActividades, 2) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Presupuesto Restante</div>
            <div class="detail-value <?= $presupuestoRestante < 0 ? 'text-danger' : 'text-primary' ?>">
                <?= config('simbolo_moneda', '$') . number_format($presupuestoRestante, 2) ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Fondos Recibidos</div>
            <div class="detail-value"><?= config('simbolo_moneda', '$') . number_format($proyecto['fondos'], 2) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Avance Financiero (Fondos)</div>
            <div class="detail-value">
                <div class="d-flex align-items-center">
                    <div class="progress flex-grow-1 me-2" style="height: 10px;">
                        <div class="progress-bar bg-<?= $avanceFinanciero >= 100 ? 'success' : ($avanceFinanciero >= 50 ? 'info' : 'warning') ?>" style="width: <?= $avanceFinanciero ?>%"></div>
                    </div>
                    <span class="badge bg-<?= $avanceFinanciero >= 100 ? 'success' : ($avanceFinanciero >= 50 ? 'info' : 'warning') ?>"><?= $avanceFinanciero ?>%</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">% Presupuesto Utilizado</div>
            <div class="detail-value">
                <div class="d-flex align-items-center">
                    <div class="progress flex-grow-1 me-2" style="height: 10px;">
                        <div class="progress-bar bg-<?= $porcentajeInvertido > 100 ? 'danger' : ($porcentajeInvertido >= 80 ? 'warning' : 'success') ?>" style="width: <?= $porcentajeInvertido ?>%"></div>
                    </div>
                    <span class="badge bg-<?= $porcentajeInvertido > 100 ? 'danger' : ($porcentajeInvertido >= 80 ? 'warning' : 'success') ?>"><?= $porcentajeInvertido ?>%</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Avance Técnico (Actividades)</div>
            <div class="detail-value">
                <div class="d-flex align-items-center mb-2">
                    <div class="progress flex-grow-1 me-2" style="height: 10px;">
                        <div class="progress-bar bg-<?= $avanceTecnico >= 100 ? 'success' : ($avanceTecnico >= 50 ? 'info' : 'warning') ?>" style="width: <?= min(100, $avanceTecnico) ?>%"></div>
                    </div>
                    <span class="badge bg-<?= $avanceTecnico >= 100 ? 'success' : ($avanceTecnico >= 50 ? 'info' : 'warning') ?>"><?= $avanceTecnico ?>%</span>
                </div>
                <small class="text-muted">
                    <i class="fas fa-check-circle text-success me-1"></i> <?= $avanceData['completadas'] ?? 0 ?> completadas
                    <i class="fas fa-spinner text-warning me-1 ms-2"></i> <?= $avanceData['en_progreso'] ?? 0 ?> en progreso
                    <i class="fas fa-clock text-primary me-1 ms-2"></i> <?= $avanceData['programadas'] ?? 0 ?> programadas
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Total Actividades</div>
            <div class="detail-value h5"><?= $avanceData['total_actividades'] ?? 0 ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Fecha de Inicio</div>
            <div class="detail-value"><?= date('d/m/Y', strtotime($proyecto['fecha_inicio'])) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Fecha de Fin</div>
            <div class="detail-value"><?= date('d/m/Y', strtotime($proyecto['fecha_fin'])) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Responsable</div>
            <div class="detail-value"><?= htmlspecialchars($proyecto['responsable_nombre'] ?? 'No asignado') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Objetivos</div>
            <div class="detail-value"><?= htmlspecialchars($proyecto['objetivos'] ?? 'Sin objetivos definidos') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Resultados Esperados</div>
            <div class="detail-value"><?= htmlspecialchars($proyecto['resultados'] ?? 'Sin resultados definidos') ?></div>
        </div>
    </div>
    
    <div class="col-md-12 mt-3">
        <h6><i class="fas fa-tasks me-2"></i>Actividades del Proyecto</h6>
        <?php if (!empty($actividades)): ?>
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Costo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($actividades as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['nombre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($a['fecha'])) ?></td>
                        <td>
                            <?php 
                            $badgeClass = [
                                'programada' => 'primary', 
                                'en_progreso' => 'warning', 
                                'completada' => 'success',
                                'cancelada' => 'secondary'
                            ][$a['estado']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $badgeClass ?>"><?= str_replace('_', ' ', $a['estado']) ?></span>
                        </td>
                        <td><?= config('simbolo_moneda', '$') . number_format($a['costo'] ?? 0, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted">No hay actividades registradas</p>
        <?php endif; ?>
    </div>
</div>
