<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_finanzas')) { redirect('index.php'); }

$categoriasIngreso = (new CategoriaContable())->getByTipo('ingreso');
$categoriasGasto = (new CategoriaContable())->getByTipo('gasto');
$proyectos = (new Proyecto())->getAll('activo');
$programas = (new Programa())->all();

$title = 'Nueva Transacción - ONG Gestión';
$pageTitle = 'Registrar Transacción';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'tipo' => $_POST['tipo'],
        'categoria_id' => $_POST['categoria_id'],
        'monto' => $_POST['monto'],
        'descripcion' => $_POST['descripcion'],
        'fecha' => $_POST['fecha'],
        'metodo_pago' => $_POST['metodo_pago'],
        'referencia' => $_POST['referencia'],
        'proyecto_id' => $_POST['proyecto_id'] ?: null,
        'programa_id' => $_POST['programa_id'] ?: null,
        'proveedor_beneficiario' => $_POST['proveedor_beneficiario'],
        'estado' => 'aprobado',
        'usuario_aprueba_id' => $_SESSION['usuario_id'],
        'fecha_aprobacion' => date('Y-m-d H:i:s')
    ];
    
    $model = new Transaccion();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Transacción registrada correctamente', 'type' => 'success'];
        redirect('index.php');
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nueva Transacción</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tipo *</label>
                <select name="tipo" class="form-select" id="tipoTransaccion" required onchange="actualizarCategorias()">
                    <option value="ingreso">Ingreso</option>
                    <option value="gasto">Gasto</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Categoría *</label>
                <select name="categoria_id" class="form-select" id="categoria" required>
                    <option value="">Seleccionar</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Monto *</label>
                <input type="number" name="monto" class="form-control" step="0.01" required>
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
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Guardar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
const categoriasIngreso = <?= json_encode(array_map(fn($c) => ['id' => $c['id'], 'nombre' => $c['nombre']], $categoriasIngreso)) ?>;
const categoriasGasto = <?= json_encode(array_map(fn($c) => ['id' => $c['id'], 'nombre' => $c['nombre']], $categoriasGasto)) ?>;

function actualizarCategorias() {
    const tipo = document.getElementById('tipoTransaccion').value;
    const select = document.getElementById('categoria');
    const cats = tipo === 'ingreso' ? categoriasIngreso : categoriasGasto;
    
    select.innerHTML = '<option value="">Seleccionar</option>';
    cats.forEach(c => {
        select.innerHTML += `<option value="${c.id}">${c.nombre}</option>`;
    });
}

actualizarCategorias();
</script>
<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
