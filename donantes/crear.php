<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_donantes')) { redirect('index.php'); }

$title = 'Nuevo Donante - ONG Gestión';
$pageTitle = 'Registrar Donante';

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
        'pais' => $_POST['pais'] ?: 'Colombia',
        'contacto_nombre' => $_POST['contacto_nombre'],
        'contacto_email' => $_POST['contacto_email'],
        'contacto_telefono' => $_POST['contacto_telefono'],
        'frecuencia_donacion' => $_POST['frecuencia_donacion'],
        'observaciones' => $_POST['observaciones'],
        'activo' => 1
    ];
    
    $model = new Donante();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Donante registrado correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nuevo Donante</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tipo Donante *</label>
                <select name="tipo_donante" class="form-select" required>
                    <option value="individual">Individual</option>
                    <option value="empresa">Empresa</option>
                    <option value="ong">ONG</option>
                    <option value="gobierno">Gobierno</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombres (Contacto)</label>
                <input type="text" name="nombres" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Razón Social</label>
                <input type="text" name="razon_social" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">NIT</label>
                <input type="text" name="nit" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">País</label>
                <input type="text" name="pais" class="form-control" value="Colombia">
            </div>
            <div class="col-md-4">
                <label class="form-label">Frecuencia Donación</label>
                <select name="frecuencia_donacion" class="form-select">
                    <option value="unica">Única</option>
                    <option value="mensual">Mensual</option>
                    <option value="trimestral">Trimestral</option>
                    <option value="semestral">Semestral</option>
                    <option value="anual">Anual</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombre Contacto</label>
                <input type="text" name="contacto_nombre" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email Contacto</label>
                <input type="email" name="contacto_email" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Teléfono Contacto</label>
                <input type="text" name="contacto_telefono" class="form-control">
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
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
