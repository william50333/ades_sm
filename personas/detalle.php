<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { 
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM personas WHERE id = ?");
$stmt->execute([$id]);
$persona = $stmt->fetch();

if (!$persona) {
    echo '<div class="alert alert-danger">Persona no encontrada</div>';
    exit;
}
?>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Nombres</div>
            <div class="detail-value"><?= htmlspecialchars($persona['nombres']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Apellidos</div>
            <div class="detail-value"><?= htmlspecialchars($persona['apellidos']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Tipo de Documento</div>
            <div class="detail-value"><?= htmlspecialchars($persona['tipo_documento']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Número de Documento</div>
            <div class="detail-value"><?= htmlspecialchars($persona['numero_documento']) ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Fecha de Nacimiento</div>
            <div class="detail-value"><?= $persona['fecha_nacimiento'] ? date('d/m/Y', strtotime($persona['fecha_nacimiento'])) : 'No especificada' ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Género</div>
            <div class="detail-value"><?= ucfirst($persona['genero'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Email</div>
            <div class="detail-value"><?= htmlspecialchars($persona['email'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Teléfono</div>
            <div class="detail-value"><?= htmlspecialchars($persona['telefono'] ?? 'No especificado') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Dirección</div>
            <div class="detail-value"><?= htmlspecialchars($persona['direccion'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Ciudad</div>
            <div class="detail-value"><?= htmlspecialchars($persona['ciudad'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">País</div>
            <div class="detail-value"><?= htmlspecialchars($persona['pais'] ?? 'Colombia') ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <div class="detail-label">Tipo de Persona</div>
            <div class="detail-value"><span class="badge bg-info"><?= ucfirst($persona['tipo_persona']) ?></span></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Profesión</div>
            <div class="detail-value"><?= htmlspecialchars($persona['profesion'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <div class="detail-label">Estado</div>
            <div class="detail-value">
                <span class="badge bg-<?= $persona['activo'] ? 'success' : 'secondary' ?>"><?= $persona['activo'] ? 'Activo' : 'Inactivo' ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Formación</div>
            <div class="detail-value"><?= htmlspecialchars($persona['formacion'] ?? 'No especificada') ?></div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="detail-label">Observaciones</div>
            <div class="detail-value"><?= htmlspecialchars($persona['observaciones'] ?? 'Sin observaciones') ?></div>
        </div>
    </div>
</div>
