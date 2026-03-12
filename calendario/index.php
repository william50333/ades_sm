<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_calendario')) { redirect('index.php'); }

$mes = $_GET['mes'] ?? date('m');
$año = $_GET['año'] ?? date('Y');
$inicio = "{$año}-{$mes}-01";
$fin = date("Y-m-t", strtotime($inicio));

$model = new Evento();
$eventos = $model->getByRango($inicio, $fin);

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM actividades WHERE fecha BETWEEN ? AND ? ORDER BY fecha, hora");
$stmt->execute([$inicio, $fin]);
$actividades = $stmt->fetchAll();

$proyectos = (new Proyecto())->getAll('activo');

$title = 'Calendario - ONG Gestión';
$pageTitle = 'Calendario de Eventos y Actividades';

// Depuración: verificar si hay eventos
$debugEventos = $db->query("SELECT COUNT(*) as total FROM eventos")->fetch();
$debugActividades = $db->query("SELECT COUNT(*) as total FROM actividades")->fetch();

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 page-title"><?= $pageTitle ?></h4>
        <small class="text-muted">Calendario de eventos y actividades programadas</small>
    </div>
    <div class="d-flex gap-2">
        <!-- Debug info -->
        <small class="text-muted me-3">
            <i class="fas fa-database me-1"></i>
            Eventos: <?= $debugEventos['total'] ?> | Actividades: <?= $debugActividades['total'] ?>
        </small>
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Evento
        </a>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary-subtle text-primary me-3">
                    <i class="fas fa-calendar"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count($eventos) ?></div>
                    <small class="text-muted">Eventos</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-success-subtle text-success me-3">
                    <i class="fas fa-tasks"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count($actividades) ?></div>
                    <small class="text-muted">Actividades</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-warning-subtle text-warning me-3">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="h4 mb-0"><?= count(array_filter($actividades, fn($a) => $a['estado'] === 'programada')) ?></div>
                    <small class="text-muted">Programadas</small>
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
                    <div class="h4 mb-0"><?= count(array_filter($actividades, fn($a) => $a['estado'] === 'completada')) ?></div>
                    <small class="text-muted">Completadas</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Mes</label>
                <select name="mes" class="form-select">
                    <?php for($i = 1; $i <= 12; $i++): ?>
                    <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>" <?= $mes == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$i)) ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Año</label>
                <select name="año" class="form-select">
                    <?php for($i = date('Y'); $i >= date('Y')-2; $i--): ?>
                    <option value="<?= $i ?>" <?= $año == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-2"></i>Cambiar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2 text-primary"></i>Calendario - <?= date('F Y', strtotime($inicio)) ?></h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Lun</th><th>Mar</th><th>Mié</th><th>Jue</th><th>Vie</th><th>Sáb</th><th>Dom</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $primerDia = date('N', strtotime($inicio));
                        $diasMes = date('t', strtotime($inicio));
                        $dia = 1;
                        for ($semana = 0; $semana < 6; $semana++):
                        ?>
                        <tr>
                            <?php for ($d = 1; $d <= 7; $d++): ?>
                            <?php if (($semana == 0 && $d < $primerDia) || $dia > $diasMes): ?>
                            <td class="text-muted" style="min-width:100px; background:#f8f9fa;"></td>
                            <?php else: ?>
                            <?php 
                                $fechaActual = "{$año}-{$mes}-" . str_pad($dia, 2, '0', STR_PAD_LEFT);
                                $eventosDia = array_filter($eventos, fn($e) => date('Y-m-d', strtotime($e['fecha_inicio'])) == $fechaActual);
                                $actividadesDia = array_filter($actividades, fn($a) => date('Y-m-d', strtotime($a['fecha'])) == $fechaActual);
                                $esHoy = date('Y-m-d') == $fechaActual;
                            ?>
                            <td style="min-width:100px; vertical-align:top; <?= $esHoy ? 'background:#e8f5e9;' : '' ?>">
                                <div class="d-flex justify-content-between">
                                    <strong class="<?= $esHoy ? 'text-success' : '' ?>"><?= $dia ?></strong>
                                    <?php if ($esHoy): ?>
                                    <small class="text-success">Hoy</small>
                                    <?php endif; ?>
                                </div>
                                <?php foreach ($eventosDia as $e): ?>
                                <div class="small p-1 mb-1 rounded" style="background:<?= $e['color'] ?>20; border-left:3px solid <?= $e['color'] ?>; cursor:pointer;" onclick="viewEvento(<?= $e['id'] ?>)" title="<?= htmlspecialchars($e['titulo']) ?>">
                                    <i class="fas fa-calendar-alt me-1" style="color:<?= $e['color'] ?>"></i>
                                    <strong><?= htmlspecialchars(substr($e['titulo'], 0, 12)) ?></strong>
                                </div>
                                <?php endforeach; ?>
                                <?php foreach ($actividadesDia as $a): ?>
                                <div class="small p-1 mb-1 rounded" style="background:#10b98120; border-left:3px solid #10b981; cursor:pointer;" onclick="viewActividad(<?= $a['id'] ?>)" title="<?= htmlspecialchars($a['nombre']) ?>">
                                    <i class="fas fa-tasks me-1" style="color:#10b981"></i>
                                    <strong><?= htmlspecialchars(substr($a['nombre'], 0, 12)) ?></strong>
                                </div>
                                <?php endforeach; ?>
                            </td>
                            <?php $dia++; endif; ?>
                            <?php endfor; ?>
                        </tr>
                        <?php if ($dia > $diasMes) break; endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2 text-primary"></i>Eventos del Mes</h5>
            </div>
            <div class="card-body p-0" style="max-height: 300px; overflow-y:auto;">
                <?php if (!empty($eventos)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($eventos as $e): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="badge" style="background:<?= $e['color'] ?>"><?= $e['tipo'] ?></span>
                                    <div class="fw-semibold"><?= htmlspecialchars($e['titulo']) ?></div>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m H:i', strtotime($e['fecha_inicio'])) ?>
                                    </small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewEvento(<?= $e['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted">No hay eventos</div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tasks me-2 text-success"></i>Actividades del Mes</h5>
            </div>
            <div class="card-body p-0" style="max-height: 300px; overflow-y:auto;">
                <?php if (!empty($actividades)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($actividades as $a): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <?php 
                                    $badgeClass = [
                                        'programada' => 'primary', 
                                        'en_progreso' => 'warning', 
                                        'completada' => 'success',
                                        'cancelada' => 'secondary'
                                    ][$a['estado']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $badgeClass ?>"><?= str_replace('_', ' ', $a['estado']) ?></span>
                                    <div class="fw-semibold"><?= htmlspecialchars($a['nombre']) ?></div>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m', strtotime($a['fecha'])) ?> <?= $a['hora'] ?? '' ?>
                                    </small>
                                </div>
                                <button class="btn btn-sm btn-outline-success" onclick="viewActividad(<?= $a['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted">No hay actividades</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Detalles</h5>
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
function viewEvento(id) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-calendar-alt me-2"></i>Detalles del Evento';
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    modal.show();
    
    fetch('<?= base_url("calendario/detalle_evento.php") ?>?id=' + id)
        .then(response => response.text())
        .then(html => {
            document.getElementById('detalleContent').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('detalleContent').innerHTML = '<p class="text-danger">Error al cargar los detalles</p>';
        });
}

function viewActividad(id) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-tasks me-2"></i>Detalles de la Actividad';
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    modal.show();
    
    fetch('<?= base_url("actividades/detalle.php") ?>?id=' + id)
        .then(response => response.text())
        .then(html => {
            document.getElementById('detalleContent').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('detalleContent').innerHTML = '<p class="text-danger">Error al cargar los detalles</p>';
        });
}
</script>

<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
