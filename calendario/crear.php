<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_calendario')) { redirect('index.php'); }

$proyectos = (new Proyecto())->getAll('activo');
$personas = (new Persona())->getActivas();

$title = 'Nuevo Evento - ONG Gestión';
$pageTitle = 'Crear Evento';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titulo' => $_POST['titulo'],
        'descripcion' => $_POST['descripcion'],
        'fecha_inicio' => $_POST['fecha_inicio'] . ' ' . ($_POST['hora_inicio'] ?? '00:00:00'),
        'fecha_fin' => $_POST['fecha_fin'] . ' ' . ($_POST['hora_fin'] ?? '23:59:59'),
        'tipo' => $_POST['tipo'],
        'lugar' => $_POST['lugar'],
        'proyecto_id' => $_POST['proyecto_id'] ?: null,
        'color' => $_POST['color'] ?? '#3498db',
        'recordatorio' => $_POST['recordatorio'] ?? 'sin_recordatorio',
        'responsable_id' => $_POST['responsable_id'] ?: null,
        'creado_por_id' => $_SESSION['usuario_id'],
        'estado' => 'programado'
    ];
    
    $model = new Evento();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Evento creado correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nuevo Evento</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Título *</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="evento">Evento</option>
                    <option value="reunion">Reunión</option>
                    <option value="capacitacion">Capacitación</option>
                    <option value="recordatorio">Recordatorio</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Fecha Inicio *</label>
                <input type="date" name="fecha_inicio" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Hora Inicio</label>
                <input type="time" name="hora_inicio" class="form-control" value="09:00">
            </div>
            <div class="col-md-6">
                <label class="form-label">Fecha Fin *</label>
                <input type="date" name="fecha_fin" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Hora Fin</label>
                <input type="time" name="hora_fin" class="form-control" value="17:00">
            </div>
            <div class="col-md-6">
                <label class="form-label">Proyecto</label>
                <select name="proyecto_id" class="form-select">
                    <option value="">Sin proyecto</option>
                    <?php foreach ($proyectos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Responsable</label>
                <select name="responsable_id" class="form-select">
                    <option value="">Sin responsable</option>
                    <?php foreach ($personas as $per): ?>
                    <option value="<?= $per['id'] ?>"><?= htmlspecialchars($per['nombres'] . ' ' . $per['apellidos']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lugar</label>
                <input type="text" name="lugar" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Color</label>
                <input type="color" name="color" class="form-control" value="#3498db">
            </div>
            <div class="col-md-3">
                <label class="form-label">Recordatorio</label>
                <select name="recordatorio" class="form-select">
                    <option value="sin_recordatorio">Sin recordatorio</option>
                    <option value="15_min">15 minutos antes</option>
                    <option value="1_hora">1 hora antes</option>
                    <option value="1_dia">1 día antes</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Guardar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
