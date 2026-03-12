<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_donantes')) { redirect('index.php'); }

$id = $_GET['id'] ?? null;
if (!$id) { redirect('index.php'); }

$model = new Donante();
$donante = $model->find($id);

if (!$donante) { redirect('index.php'); }

$title = 'Editar Donante - ONG Gestión';
$pageTitle = 'Editar Donante';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'tipo_donante' => $_POST['tipo_donante'],
        'nombres' => $_POST['nombres'],
        'razon_social' => $_POST['razon_social'],
        'nit' => $_POST['nit'],
        'tipo_documento' => $_POST['tipo_documento'],
        'numero_documento' => $_POST['numero_documento'],
        'email' => $_POST['email'],
        'telefono' => $_POST['telefono'],
        'direccion' => $_POST['direccion'],
        'ciudad' => $_POST['ciudad'],
        'pais' => $_POST['pais'],
        'contacto_nombre' => $_POST['contacto_nombre'],
        'contacto_email' => $_POST['contacto_email'],
        'contacto_telefono' => $_POST['contacto_telefono'],
        'frecuencia_donacion' => $_POST['frecuencia_donacion'],
        'observaciones' => $_POST['observaciones'],
        'activo' => $_POST['activo'] ?? 1
    ];
    
    $model->update($id, $data);
    $_SESSION['flash'] = ['message' => 'Donante actualizado correctamente', 'type' => 'success'];
    redirect('index.php');
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Editar Donante</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tipo Donante *</label>
                <select name="tipo_donante" class="form-select" required>
                    <option value="individual" <?= $donante['tipo_donante'] == 'individual' ? 'selected' : '' ?>>Individual</option>
                    <option value="empresa" <?= $donante['tipo_donante'] == 'empresa' ? 'selected' : '' ?>>Empresa</option>
                    <option value="ong" <?= $donante['tipo_donante'] == 'ong' ? 'selected' : '' ?>>ONG</option>
                    <option value="gobierno" <?= $donante['tipo_donante'] == 'gobierno' ? 'selected' : '' ?>>Gobierno</option>
                    <option value="otro" <?= $donante['tipo_donante'] == 'otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombres (Contacto)</label>
                <input type="text" name="nombres" class="form-control" value="<?= htmlspecialchars($donante['nombres']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Razón Social</label>
                <input type="text" name="razon_social" class="form-control" value="<?= htmlspecialchars($donante['razon_social']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">NIT</label>
                <input type="text" name="nit" class="form-control" value="<?= htmlspecialchars($donante['nit']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($donante['email']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($donante['telefono']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($donante['direccion']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($donante['ciudad']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">País</label>
                <input type="text" name="pais" class="form-control" value="<?= htmlspecialchars($donante['pais']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Frecuencia Donación</label>
                <select name="frecuencia_donacion" class="form-select">
                    <option value="unica" <?= $donante['frecuencia_donacion'] == 'unica' ? 'selected' : '' ?>>Única</option>
                    <option value="mensual" <?= $donante['frecuencia_donacion'] == 'mensual' ? 'selected' : '' ?>>Mensual</option>
                    <option value="trimestral" <?= $donante['frecuencia_donacion'] == 'trimestral' ? 'selected' : '' ?>>Trimestral</option>
                    <option value="semestral" <?= $donante['frecuencia_donacion'] == 'semestral' ? 'selected' : '' ?>>Semestral</option>
                    <option value="anual" <?= $donante['frecuencia_donacion'] == 'anual' ? 'selected' : '' ?>>Anual</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombre Contacto</label>
                <input type="text" name="contacto_nombre" class="form-control" value="<?= htmlspecialchars($donante['contacto_nombre']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email Contacto</label>
                <input type="email" name="contacto_email" class="form-control" value="<?= htmlspecialchars($donante['contacto_email']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Teléfono Contacto</label>
                <input type="text" name="contacto_telefono" class="form-control" value="<?= htmlspecialchars($donante['contacto_telefono']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="activo" class="form-select">
                    <option value="1" <?= $donante['activo'] ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= !$donante['activo'] ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="3"><?= htmlspecialchars($donante['observaciones']) ?></textarea>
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
