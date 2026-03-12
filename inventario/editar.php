<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_inventario')) { redirect('index.php'); }

$id = $_GET['id'] ?? null;
if (!$id) { redirect('index.php'); }

$model = new Inventario();
$item = $model->find($id);
$categorias = (new CategoriaInventario())->all();

if (!$item) { redirect('index.php'); }

$title = 'Editar Item - ONG Gestión';
$pageTitle = 'Editar Item de Inventario';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'categoria_id' => $_POST['categoria_id'],
        'unidad_medida' => $_POST['unidad_medida'],
        'cantidad_minima' => $_POST['cantidad_minima'] ?: 0,
        'ubicacion' => $_POST['ubicacion'],
        'estado' => $_POST['estado'],
        'costo_unitario' => $_POST['costo_unitario'] ?: 0,
        'proveedor' => $_POST['proveedor'],
        'observaciones' => $_POST['observaciones']
    ];
    
    $model->update($id, $data);
    $_SESSION['flash'] = ['message' => 'Item actualizado correctamente', 'type' => 'success'];
    redirect('index.php');
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Editar Item</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($item['nombre']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Código</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($item['codigo']) ?>" disabled>
            </div>
            <div class="col-md-3">
                <label class="form-label">Categoría *</label>
                <select name="categoria_id" class="form-select" required>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $item['categoria_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad Actual</label>
                <input type="number" name="cantidad_actual" class="form-control" value="<?= $item['cantidad_actual'] ?>" disabled>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad Mínima</label>
                <input type="number" name="cantidad_minima" class="form-control" value="<?= $item['cantidad_minima'] ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Unidad Medida</label>
                <input type="text" name="unidad_medida" class="form-control" value="<?= htmlspecialchars($item['unidad_medida']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Ubicación</label>
                <input type="text" name="ubicacion" class="form-control" value="<?= htmlspecialchars($item['ubicacion']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Costo Unitario</label>
                <input type="number" name="costo_unitario" class="form-control" step="0.01" value="<?= $item['costo_unitario'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="disponible" <?= $item['estado'] == 'disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="en_uso" <?= $item['estado'] == 'en_uso' ? 'selected' : '' ?>>En Uso</option>
                    <option value="dañado" <?= $item['estado'] == 'dañado' ? 'selected' : '' ?>>Dañado</option>
                    <option value="baja" <?= $item['estado'] == 'baja' ? 'selected' : '' ?>>Dado de Baja</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Proveedor</label>
                <input type="text" name="proveedor" class="form-control" value="<?= htmlspecialchars($item['proveedor']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($item['descripcion']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Observaciones</label>
                <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($item['observaciones']) ?></textarea>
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
