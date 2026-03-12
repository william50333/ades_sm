<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_finanzas')) { redirect('index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'año' => $_POST['año'],
        'mes' => $_POST['mes'] ?: null,
        'categoria_id' => $_POST['categoria_id'],
        'monto_presupuestado' => $_POST['monto_presupuestado'],
        'monto_ejecutado' => 0
    ];
    
    (new Presupuesto())->create($data);
    $_SESSION['flash'] = ['message' => 'Presupuesto creado correctamente', 'type' => 'success'];
}

redirect('presupuesto.php');
