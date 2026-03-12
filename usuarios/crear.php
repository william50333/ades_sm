<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_usuarios')) { redirect('index.php'); }

$roles = (new Rol())->all();
$personas = (new Persona())->getActivas();

$title = 'Nuevo Usuario - ONG Gestión';
$pageTitle = 'Crear Usuario';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== $_POST['password_confirm']) {
        $_SESSION['flash'] = ['message' => 'Las contraseñas no coinciden', 'type' => 'error'];
        redirect('crear.php');
    }
    
    $data = [
        'username' => $_POST['username'],
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
        'email' => $_POST['email'],
        'rol_id' => $_POST['rol_id'],
        'persona_id' => $_POST['persona_id'] ?: null,
        'activo' => 1
    ];
    
    $model = new Usuario();
    $id = $model->create($data);
    
    if ($id) {
        $_SESSION['flash'] = ['message' => 'Usuario creado correctamente', 'type' => 'success'];
        redirect('index.php');
    } else {
        $_SESSION['flash'] = ['message' => 'Error al crear usuario. Puede que el usuario o email ya exista.', 'type' => 'error'];
    }
}

ob_start();
?>
<div class="card">
    <div class="card-header"><h5 class="mb-0">Nuevo Usuario</h5></div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Usuario *</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contraseña *</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirmar Contraseña *</label>
                <input type="password" name="password_confirm" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Rol *</label>
                <select name="rol_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Persona Vinculada</label>
                <select name="persona_id" class="form-select">
                    <option value="">Ninguna</option>
                    <?php foreach ($personas as $per): ?>
                    <option value="<?= $per['id'] ?>"><?= htmlspecialchars($per['nombres'] . ' ' . $per['apellidos']) ?></option>
                    <?php endforeach; ?>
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
