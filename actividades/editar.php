<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_actividades')) { redirect('index.php'); }

$id = $_GET['id'] ?? null;
if (!$id) { redirect('index.php'); }

$model = new Actividad();
$actividad = $model->find($id);
$proyectos = (new Proyecto())->getAll('activo');
$personas = (new Persona())->getActivas();

if (!$actividad) { redirect('index.php'); }

$title = 'Editar Actividad - ONG Gestión';
$pageTitle = 'Editar Actividad';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'proyecto_id' => $_POST['proyecto_id'],
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'fecha' => $_POST['fecha'],
        'hora' => $_POST['hora'],
        'duracion_minutos' => $_POST['duracion_minutos'] ?: 60,
        'lugar' => $_POST['lugar'],
        'tipo' => $_POST['tipo'],
        'responsable_id' => $_POST['responsable_id'],
        'estado' => $_POST['estado'],
        'costo' => $_POST['costo'] ?: 0,
        'observaciones' => $_POST['observaciones']
    ];
    
    $model->update($id, $data);
    $_SESSION['flash'] = ['message' => 'Actividad actualizada correctamente', 'type' => 'success'];
    redirect('index.php');
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Editar Actividad</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($actividad['nombre']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="reunion" <?= $actividad['tipo'] == 'reunion' ? 'selected' : '' ?>>Reunión</option>
                    <option value="capacitacion" <?= $actividad['tipo'] == 'capacitacion' ? 'selected' : '' ?>>Capacitación</option>
                    <option value="evento" <?= $actividad['tipo'] == 'evento' ? 'selected' : '' ?>>Evento</option>
                    <option value="visita" <?= $actividad['tipo'] == 'visita' ? 'selected' : '' ?>>Visita</option>
                    <option value="otro" <?= $actividad['tipo'] == 'otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Proyecto *</label>
                <select name="proyecto_id" class="form-select" required>
                    <?php foreach ($proyectos as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $actividad['proyecto_id'] == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Responsable *</label>
                <select name="responsable_id" class="form-select" required>
                    <?php foreach ($personas as $per): ?>
                    <option value="<?= $per['id'] ?>" <?= $actividad['responsable_id'] == $per['id'] ? 'selected' : '' ?>><?= htmlspecialchars($per['nombres'] . ' ' . $per['apellidos']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha *</label>
                <input type="date" name="fecha" class="form-control" value="<?= $actividad['fecha'] ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hora *</label>
                <input type="time" name="hora" class="form-control" value="<?= $actividad['hora'] ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Duración (minutos)</label>
                <input type="number" name="duracion_minutos" class="form-control" value="<?= $actividad['duracion_minutos'] ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Lugar</label>
                <input type="text" name="lugar" class="form-control" value="<?= htmlspecialchars($actividad['lugar']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="programada" <?= $actividad['estado'] == 'programada' ? 'selected' : '' ?>>Programada</option>
                    <option value="en_progreso" <?= $actividad['estado'] == 'en_progreso' ? 'selected' : '' ?>>En Progreso</option>
                    <option value="completada" <?= $actividad['estado'] == 'completada' ? 'selected' : '' ?>>Completada</option>
                    <option value="cancelada" <?= $actividad['estado'] == 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Costo ($)</label>
                <input type="number" name="costo" class="form-control" value="<?= $actividad['costo'] ?? 0 ?>" min="0" step="0.01">
                <small class="text-muted">Monto invertido en esta actividad</small>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($actividad['descripcion']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($actividad['observaciones']) ?></textarea>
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
