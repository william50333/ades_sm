<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_donaciones')) { redirect('index.php'); }

$donantes = (new Donante())->getAll(1);
$proyectos = (new Proyecto())->getAll('activo');
$programas = (new Programa())->all();

$title = 'Nueva Donación - ONG Gestión';
$pageTitle = 'Registrar Donación';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'donante_id' => $_POST['donante_id'],
        'tipo' => $_POST['tipo'],
        'monto' => $_POST['monto'],
        'descripcion' => $_POST['descripcion'],
        'fecha' => $_POST['fecha'],
        'metodo_pago' => $_POST['metodo_pago'],
        'referencia' => $_POST['referencia'],
        'proyecto_id' => $_POST['proyecto_id'] ?: null,
        'programa_id' => $_POST['programa_id'] ?: null,
        'estado' => $_POST['estado'] ?? 'pendiente',
        'observacion' => $_POST['observacion']
    ];
    
    $model = new Donacion();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Donación registrada correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nueva Donación</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Donante *</label>
                <select name="donante_id" class="form-select" required>
                    <option value="">Seleccionar donante</option>
                    <?php foreach ($donantes as $d): ?>
                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombres'] ?: $d['razon_social']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo *</label>
                <select name="tipo" class="form-select" required>
                    <option value="monetaria">Monetaria</option>
                    <option value="especie">Especie</option>
                    <option value="servicio">Servicio</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Monto</label>
                <input type="number" name="monto" class="form-control" step="0.01">
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha *</label>
                <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Método Pago</label>
                <select name="metodo_pago" class="form-select">
                    <option value="efectivo">Efectivo</option>
                    <option value="transferencia">Transferencia</option>
                    <option value="cheque">Cheque</option>
                    <option value="tarjeta">Tarjeta</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Referencia</label>
                <input type="text" name="referencia" class="form-control">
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
                <label class="form-label">Programa</label>
                <select name="programa_id" class="form-select">
                    <option value="">Sin programa</option>
                    <?php foreach ($programas as $prog): ?>
                    <option value="<?= $prog['id'] ?>"><?= htmlspecialchars($prog['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="pendiente">Pendiente</option>
                    <option value="confirmada">Confirmada</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Observación</label>
                <textarea name="observacion" class="form-control" rows="2"></textarea>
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
