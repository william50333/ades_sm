<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_proyectos')) { redirect('index.php'); }

$personas = (new Persona())->getActivas();

$title = 'Nuevo Proyecto - ONG Gestión';
$pageTitle = 'Crear Proyecto';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'donors' => $_POST['donors'],
        'presupuesto' => $_POST['presupuesto'] ?: 0,
        'fondos' => $_POST['fondos'] ?: 0,
        'fecha_inicio' => $_POST['fecha_inicio'],
        'fecha_fin' => $_POST['fecha_fin'],
        'estado' => $_POST['estado'],
        'responsable_id' => $_POST['responsable_id'] ?: null,
        'objetivos' => $_POST['objetivos'],
        'resultados' => $_POST['resultados']
    ];
    
    $model = new Proyecto();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Proyecto creado correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nuevo Proyecto</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="planificacion">Planificación</option>
                    <option value="activo">Activo</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Presupuesto</label>
                <input type="number" name="presupuesto" class="form-control" step="0.01">
            </div>
            <div class="col-md-6">
                <label class="form-label">Fondos</label>
                <input type="number" name="fondos" class="form-control" step="0.01">
            </div>
            <div class="col-md-6">
                <label class="form-label">Fecha Inicio *</label>
                <input type="date" name="fecha_inicio" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Fecha Fin *</label>
                <input type="date" name="fecha_fin" class="form-control" required>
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
                <label class="form-label">Donantes</label>
                <input type="text" name="donors" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Objetivos</label>
                <textarea name="objetivos" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Resultados Esperados</label>
                <textarea name="resultados" class="form-control" rows="2"></textarea>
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
include dirname(__DIR__) . '/app/Views/layout.php';
