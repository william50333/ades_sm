<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_inventario')) { redirect('index.php'); }

$categorias = (new CategoriaInventario())->all();

$title = 'Nuevo Item - ONG Gestión';
$pageTitle = 'Agregar al Inventario';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'] ?: 'INV-' . time();
    
    $data = [
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'categoria_id' => $_POST['categoria_id'],
        'codigo' => $codigo,
        'unidad_medida' => $_POST['unidad_medida'],
        'cantidad_minima' => $_POST['cantidad_minima'] ?: 0,
        'cantidad_actual' => $_POST['cantidad_actual'] ?: 0,
        'ubicacion' => $_POST['ubicacion'],
        'estado' => 'disponible',
        'fecha_adquisicion' => $_POST['fecha_adquisicion'] ?: date('Y-m-d'),
        'costo_unitario' => $_POST['costo_unitario'] ?: 0,
        'proveedor' => $_POST['proveedor'],
        'observaciones' => $_POST['observaciones']
    ];
    
    $model = new Inventario();
    $id = $model->create($data);
    
    if ($id) {
        if ($data['cantidad_actual'] > 0) {
            (new MovimientoInventario())->registrarMovimiento($id, 'entrada', $data['cantidad_actual'], 'Inventario inicial');
        }
        $_SESSION['flash'] = ['message' => 'Item registrado correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nuevo Item</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Código</label>
                <input type="text" name="codigo" class="form-control" placeholder="Auto si vacío">
            </div>
            <div class="col-md-3">
                <label class="form-label">Categoría *</label>
                <select name="categoria_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad</label>
                <input type="number" name="cantidad_actual" class="form-control" value="0">
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad Mínima</label>
                <input type="number" name="cantidad_minima" class="form-control" value="0">
            </div>
            <div class="col-md-4">
                <label class="form-label">Unidad Medida</label>
                <input type="text" name="unidad_medida" class="form-control" value="und">
            </div>
            <div class="col-md-6">
                <label class="form-label">Ubicación</label>
                <input type="text" name="ubicacion" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Costo Unitario</label>
                <input type="number" name="costo_unitario" class="form-control" step="0.01">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Adquisición</label>
                <input type="date" name="fecha_adquisicion" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Proveedor</label>
                <input type="text" name="proveedor" class="form-control">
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
