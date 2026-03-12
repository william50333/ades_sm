<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_voluntarios')) { redirect('index.php'); }

$title = 'Nuevo Voluntario - ONG Gestión';
$pageTitle = 'Registrar Voluntario';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombres' => $_POST['nombres'],
        'apellidos' => $_POST['apellidos'],
        'tipo_documento' => $_POST['tipo_documento'],
        'numero_documento' => $_POST['numero_documento'],
        'email' => $_POST['email'],
        'telefono' => $_POST['telefono'],
        'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?: null,
        'profesion' => $_POST['profesion'],
        'disponibilidad' => $_POST['disponibilidad'],
        'habilidades' => $_POST['habilidades'],
        'experiencia' => $_POST['experiencia'],
        'horas_mes' => $_POST['horas_mes'] ?: 0,
        'fecha_ingreso' => $_POST['fecha_ingreso'],
        'estado' => 'activo',
        'observaciones' => $_POST['observaciones']
    ];
    
    $model = new Voluntario();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Voluntario registrado correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nuevo Voluntario</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombres *</label>
                <input type="text" name="nombres" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellidos *</label>
                <input type="text" name="apellidos" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo Documento</label>
                <select name="tipo_documento" class="form-select">
                    <option value="CC">Cédula</option>
                    <option value="TI">Tarjeta Identidad</option>
                    <option value="CE">Cédula Extranjería</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Número Documento</label>
                <input type="text" name="numero_documento" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Profesión</label>
                <input type="text" name="profesion" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Disponibilidad</label>
                <input type="text" name="disponibilidad" class="form-control" placeholder="Ej: Fin de semana, Mañanas">
            </div>
            <div class="col-md-3">
                <label class="form-label">Horas/Mes</label>
                <input type="number" name="horas_mes" class="form-control" value="0">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Ingreso *</label>
                <input type="date" name="fecha_ingreso" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Habilidades</label>
                <textarea name="habilidades" class="form-control" rows="2" placeholder="Ej: Docencia, primeros auxilios"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Experiencia</label>
                <textarea name="experiencia" class="form-control" rows="2"></textarea>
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
