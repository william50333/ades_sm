<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_personas')) { redirect('index.php'); }

$id = $_GET['id'] ?? null;
if (!$id) { redirect('index.php'); }

$model = new Persona();
$persona = $model->find($id);

if (!$persona) { redirect('index.php'); }

$title = 'Editar Persona - ONG Gestión';
$pageTitle = 'Editar Persona';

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
        'ciudad' => $_POST['ciudad'],
        'pais' => $_POST['pais'],
        'tipo_persona' => $_POST['tipo_persona'],
        'profesion' => $_POST['profesion'],
        'formacion' => $_POST['formacion'],
        'observaciones' => $_POST['observaciones'],
        'activo' => $_POST['activo'] ?? 1
    ];
    
    $model->update($id, $data);
    $_SESSION['flash'] = ['message' => 'Persona actualizada correctamente', 'type' => 'success'];
    redirect('index.php');
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Editar Persona</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombres *</label>
                <input type="text" name="nombres" class="form-control" value="<?= htmlspecialchars($persona['nombres']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellidos *</label>
                <input type="text" name="apellidos" class="form-control" value="<?= htmlspecialchars($persona['apellidos']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo Documento</label>
                <select name="tipo_documento" class="form-select">
                    <option value="CC" <?= $persona['tipo_documento'] == 'CC' ? 'selected' : '' ?>>Cédula</option>
                    <option value="TI" <?= $persona['tipo_documento'] == 'TI' ? 'selected' : '' ?>>Tarjeta Identidad</option>
                    <option value="CE" <?= $persona['tipo_documento'] == 'CE' ? 'selected' : '' ?>>Cédula Extranjería</option>
                    <option value="PAS" <?= $persona['tipo_documento'] == 'PAS' ? 'selected' : '' ?>>Pasaporte</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Número Documento</label>
                <input type="text" name="numero_documento" class="form-control" value="<?= htmlspecialchars($persona['numero_documento']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control" value="<?= $persona['fecha_nacimiento'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Género</label>
                <select name="genero" class="form-select">
                    <option value="">Seleccionar</option>
                    <option value="masculino" <?= $persona['genero'] == 'masculino' ? 'selected' : '' ?>>Masculino</option>
                    <option value="femenino" <?= $persona['genero'] == 'femenino' ? 'selected' : '' ?>>Femenino</option>
                    <option value="otro" <?= $persona['genero'] == 'otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($persona['email']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($persona['telefono']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($persona['direccion']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($persona['ciudad']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">País</label>
                <input type="text" name="pais" class="form-control" value="<?= htmlspecialchars($persona['pais']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tipo *</label>
                <select name="tipo_persona" class="form-select" required>
                    <option value="miembro" <?= $persona['tipo_persona'] == 'miembro' ? 'selected' : '' ?>>Miembro</option>
                    <option value="voluntario" <?= $persona['tipo_persona'] == 'voluntario' ? 'selected' : '' ?>>Voluntario</option>
                    <option value="beneficiario" <?= $persona['tipo_persona'] == 'beneficiario' ? 'selected' : '' ?>>Beneficiario</option>
                    <option value="donante" <?= $persona['tipo_persona'] == 'donante' ? 'selected' : '' ?>>Donante</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Profesión</label>
                <input type="text" name="profesion" class="form-control" value="<?= htmlspecialchars($persona['profesion']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select name="activo" class="form-select">
                    <option value="1" <?= $persona['activo'] ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= !$persona['activo'] ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Formación</label>
                <textarea name="formacion" class="form-control" rows="2"><?= htmlspecialchars($persona['formacion']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($persona['observaciones']) ?></textarea>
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
