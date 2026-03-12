<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_beneficiarios')) { redirect('index.php'); }

$id = $_GET['id'] ?? null;
if (!$id) { redirect('index.php'); }

$model = new Beneficiario();
$beneficiario = $model->find($id);
$programas = (new Programa())->all();

if (!$beneficiario) { redirect('index.php'); }

$title = 'Editar Beneficiario - ONG Gestión';
$pageTitle = 'Editar Beneficiario';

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
        'estado' => $_POST['estado'],
        'observaciones' => $_POST['observaciones']
    ];
    
    $model->update($id, $data);
    $_SESSION['flash'] = ['message' => 'Beneficiario actualizado correctamente', 'type' => 'success'];
    header('Location: index.php');
    exit;
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Editar Beneficiario</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombres *</label>
                <input type="text" name="nombres" class="form-control" value="<?= htmlspecialchars($beneficiario['nombres']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellidos *</label>
                <input type="text" name="apellidos" class="form-control" value="<?= htmlspecialchars($beneficiario['apellidos']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo Documento</label>
                <select name="tipo_documento" class="form-select">
                    <option value="CC" <?= $beneficiario['tipo_documento'] == 'CC' ? 'selected' : '' ?>>Cédula</option>
                    <option value="TI" <?= $beneficiario['tipo_documento'] == 'TI' ? 'selected' : '' ?>>Tarjeta Identidad</option>
                    <option value="RC" <?= $beneficiario['tipo_documento'] == 'RC' ? 'selected' : '' ?>>Registro Civil</option>
                    <option value="CE" <?= $beneficiario['tipo_documento'] == 'CE' ? 'selected' : '' ?>>Cédula Extranjería</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Número Documento</label>
                <input type="text" name="numero_documento" class="form-control" value="<?= htmlspecialchars($beneficiario['numero_documento']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control" value="<?= $beneficiario['fecha_nacimiento'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Género</label>
                <select name="genero" class="form-select">
                    <option value="">Seleccionar</option>
                    <option value="masculino" <?= $beneficiario['genero'] == 'masculino' ? 'selected' : '' ?>>Masculino</option>
                    <option value="femenino" <?= $beneficiario['genero'] == 'femenino' ? 'selected' : '' ?>>Femenino</option>
                    <option value="otro" <?= $beneficiario['genero'] == 'otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($beneficiario['email']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($beneficiario['telefono']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($beneficiario['direccion']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Barrio</label>
                <input type="text" name="barrio" class="form-control" value="<?= htmlspecialchars($beneficiario['barrio']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($beneficiario['ciudad']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tipo Beneficiario *</label>
                <select name="tipo_beneficiario" class="form-select" required>
                    <option value="nino" <?= $beneficiario['tipo_beneficiario'] == 'nino' ? 'selected' : '' ?>>Niño</option>
                    <option value="adolescente" <?= $beneficiario['tipo_beneficiario'] == 'adolescente' ? 'selected' : '' ?>>Adolescente</option>
                    <option value="adulto" <?= $beneficiario['tipo_beneficiario'] == 'adulto' ? 'selected' : '' ?>>Adulto</option>
                    <option value="adulto_mayor" <?= $beneficiario['tipo_beneficiario'] == 'adulto_mayor' ? 'selected' : '' ?>>Adulto Mayor</option>
                    <option value="familia" <?= $beneficiario['tipo_beneficiario'] == 'familia' ? 'selected' : '' ?>>Familia</option>
                    <option value="otro" <?= $beneficiario['tipo_beneficiario'] == 'otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Programa</label>
                <select name="programa_id" class="form-select">
                    <option value="">Sin programa</option>
                    <?php foreach ($programas as $prog): ?>
                    <option value="<?= $prog['id'] ?>" <?= $beneficiario['programa_id'] == $prog['id'] ? 'selected' : '' ?>><?= htmlspecialchars($prog['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="activo" <?= $beneficiario['estado'] == 'activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="inactivo" <?= $beneficiario['estado'] == 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    <option value="egresado" <?= $beneficiario['estado'] == 'egresado' ? 'selected' : '' ?>>Egresado</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ingresos Familiares</label>
                <input type="number" name="ingresos_familiar" class="form-control" step="0.01" value="<?= $beneficiario['ingresos_familiar'] ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label"># Integrantes Familia</label>
                <input type="number" name="num_integrantes_familia" class="form-control" value="<?= $beneficiario['num_integrantes_familia'] ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Condición Especial</label>
                <input type="text" name="condicion_especial" class="form-control" value="<?= htmlspecialchars($beneficiario['condicion_especial']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="3"><?= htmlspecialchars($beneficiario['observaciones']) ?></textarea>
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
