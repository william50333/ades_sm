<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_actividades')) { redirect('index.php'); }

$proyectos = (new Proyecto())->getAll('activo');
$personas = (new Persona())->getActivas();

$title = 'Nueva Actividad - ONG Gestión';
$pageTitle = 'Crear Actividad';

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
        'estado' => 'programada',
        'costo' => $_POST['costo'] ?: 0,
        'observaciones' => $_POST['observaciones']
    ];
    
    $model = new Actividad();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Actividad creada correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nueva Actividad</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="reunion">Reunión</option>
                    <option value="capacitacion">Capacitación</option>
                    <option value="evento">Evento</option>
                    <option value="visita">Visita</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Proyecto *</label>
                <select name="proyecto_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <?php foreach ($proyectos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Responsable *</label>
                <select name="responsable_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <?php foreach ($personas as $per): ?>
                    <option value="<?= $per['id'] ?>"><?= htmlspecialchars($per['nombres'] . ' ' . $per['apellidos']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha *</label>
                <input type="date" name="fecha" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hora *</label>
                <input type="time" name="hora" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Duración (minutos)</label>
                <input type="number" name="duracion_minutos" class="form-control" value="60">
            </div>
            <div class="col-md-6">
                <label class="form-label">Costo ($)</label>
                <input type="number" name="costo" class="form-control" value="0" min="0" step="0.01">
                <small class="text-muted">Monto invertido en esta actividad</small>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="programada">Programada</option>
                    <option value="en_progreso">En Progreso</option>
                    <option value="completada">Completada</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lugar</label>
                <input type="text" name="lugar" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="2"></textarea>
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
