<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_beneficiarios')) { redirect('index.php'); }

$programas = (new Programa())->all();
$title = 'Nuevo Beneficiario - ONG Gestión';
$pageTitle = 'Registrar Beneficiario';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombres' => $_POST['nombres'],
        'apellidos' => $_POST['apellidos'],
        'tipo_documento' => $_POST['tipo_documento'],
        'numero_documento' => $_POST['numero_documento'],
        'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?: null,
        'genero' => $_POST['genero'],
        'email' => $_POST['email'],
        'telefono' => $_POST['telefono'],
        'direccion' => $_POST['direccion'],
        'barrio' => $_POST['barrio'],
        'ciudad' => $_POST['ciudad'],
        'tipo_beneficiario' => $_POST['tipo_beneficiario'],
        'condicion_especial' => $_POST['condicion_especial'],
        'ingresos_familiar' => $_POST['ingresos_familiar'] ?: 0,
        'num_integrantes_familia' => $_POST['num_integrantes_familia'] ?: 1,
        'programa_id' => $_POST['programa_id'] ?: null,
        'fecha_ingreso' => $_POST['fecha_ingreso'],
        'estado' => 'activo',
        'observaciones' => $_POST['observaciones']
    ];
    
    $model = new Beneficiario();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Beneficiario registrado correctamente', 'type' => 'success'];
        header('Location: index.php');
        exit;
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nuevo Beneficiario</h5></div>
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
                    <option value="RC">Registro Civil</option>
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
                <label class="form-label">Género</label>
                <select name="genero" class="form-select">
                    <option value="">Seleccionar</option>
                    <option value="masculino">Masculino</option>
                    <option value="femenino">Femenino</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Barrio</label>
                <input type="text" name="barrio" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tipo Beneficiario *</label>
                <select name="tipo_beneficiario" class="form-select" required>
                    <option value="nino">Niño</option>
                    <option value="adolescente">Adolescente</option>
                    <option value="adulto">Adulto</option>
                    <option value="adulto_mayor">Adulto Mayor</option>
                    <option value="familia">Familia</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Programa</label>
                <select name="programa_id" class="form-select">
                    <option value="">Sin programa</option>
                    <?php foreach ($programas as $prog): ?>
                    <option value="<?= $prog['id'] ?>"><?= htmlspecialchars($prog['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha Ingreso *</label>
                <input type="date" name="fecha_ingreso" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ingresos Familiares</label>
                <input type="number" name="ingresos_familiar" class="form-control" step="0.01">
            </div>
            <div class="col-md-4">
                <label class="form-label"># Integrantes Familia</label>
                <input type="number" name="num_integrantes_familia" class="form-control" value="1">
            </div>
            <div class="col-md-4">
                <label class="form-label">Condición Especial</label>
                <input type="text" name="condicion_especial" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Guardar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$basePath = $_SERVER['DOCUMENT_ROOT'] . '/ong_management';
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
