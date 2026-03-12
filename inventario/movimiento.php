<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_inventario')) { redirect('index.php'); }

$id = $_GET['id'] ?? null;
if (!$id) { redirect('index.php'); }

$item = (new Inventario())->find($id);
$proyectos = (new Proyecto())->getAll('activo');

if (!$item) { redirect('index.php'); }

$title = 'Movimiento - ONG Gestión';
$pageTitle = 'Registrar Movimiento';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        (new MovimientoInventario())->registrarMovimiento(
            $id, 
            $_POST['tipo'], 
            (int)$_POST['cantidad'], 
            $_POST['motivo'],
            $_POST['proyecto_id'] ?: null
        );
        $_SESSION['flash'] = ['message' => 'Movimiento registrado correctamente', 'type' => 'success'];
    } catch (Exception $e) {
        $_SESSION['flash'] = ['message' => $e->getMessage(), 'type' => 'error'];
    }
    redirect('index.php');
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Registrar Movimiento - <?= htmlspecialchars($item['nombre']) ?></h5></div>
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Stock actual:</strong> <?= $item['cantidad_actual'] ?> <?= htmlspecialchars($item['unidad_medida']) ?>
        </div>
        <form method="post" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tipo *</label>
                <select name="tipo" class="form-select" required>
                    <option value="entrada">Entrada</option>
                    <option value="salida">Salida</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad *</label>
                <input type="number" name="cantidad" class="form-control" min="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Proyecto</label>
                <select name="proyecto_id" class="form-select">
                    <option value="">Sin proyecto</option>
                    <?php foreach ($proyectos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Motivo *</label>
                <textarea name="motivo" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Registrar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
