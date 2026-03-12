<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_usuarios')) { redirect('index.php'); }

$model = new Usuario();
$usuarios = $model->getAllWithRoles();
$roles = (new Rol())->all();

$title = 'Usuarios - ONG Gestión';
$pageTitle = 'Gestión de Usuarios';

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Usuarios</h4>
    <a href="crear.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Nuevo Usuario</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Último Login</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge bg-primary"><?= $u['rol_nombre'] ?></span></td>
                    <td><?= $u['ultimo_login'] ? date('d/m/Y H:i', strtotime($u['ultimo_login'])) : 'Nunca' ?></td>
                    <td><span class="badge bg-<?= $u['activo'] ? 'success' : 'secondary' ?>"><?= $u['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                    <td>
                        <a href="editar.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($usuarios)): ?>
                <tr><td colspan="7" class="text-center py-4 text-muted">No hay usuarios registrados</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
include $_SERVER['DOCUMENT_ROOT'] . '/ong_management/app/Views/layout.php';
