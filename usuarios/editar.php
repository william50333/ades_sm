<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_usuarios')) { redirect('index.php'); }

$id = $_GET['id'] ?? null;
if (!$id) { redirect('index.php'); }

$model = new Usuario();
$usuario = $model->find($id);
$roles = (new Rol())->all();
$personas = (new Persona())->getActivas();

if (!$usuario) { redirect('index.php'); }

$title = 'Editar Usuario - ONG Gestión';
$pageTitle = 'Editar Usuario';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'email' => $_POST['email'],
        'rol_id' => $_POST['rol_id'],
        'persona_id' => $_POST['persona_id'] ?: null,
        'activo' => $_POST['activo'] ?? 1
    ];
    
    if (!empty($_POST['password'])) {
        if ($_POST['password'] !== $_POST['password_confirm']) {
            $_SESSION['flash'] = ['message' => 'Las contraseñas no coinciden', 'type' => 'error'];
            redirect('editar.php?id=' . $id);
        }
        $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }
    
    $model->update($id, $data);
    $_SESSION['flash'] = ['message' => 'Usuario actualizado correctamente', 'type' => 'success'];
    redirect('index.php');
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Editar Usuario</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Usuario</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['username']) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nueva Contraseña</label>
                <input type="password" name="password" class="form-control" minlength="6" placeholder="Dejar en blanco para mantener">
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirmar Contraseña</label>
                <input type="password" name="password_confirm" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Rol *</label>
                <select name="rol_id" class="form-select" required>
                    <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= $usuario['rol_id'] == $r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Persona Vinculada</label>
                <select name="persona_id" class="form-select">
                    <option value="">Ninguna</option>
                    <?php foreach ($personas as $per): ?>
                    <option value="<?= $per['id'] ?>" <?= $usuario['persona_id'] == $per['id'] ? 'selected' : '' ?>><?= htmlspecialchars($per['nombres'] . ' ' . $per['apellidos']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select name="activo" class="form-select">
                    <option value="1" <?= $usuario['activo'] ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= !$usuario['activo'] ? 'selected' : '' ?>>Inactivo</option>
                </select>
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
