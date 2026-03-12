<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$año = $_GET['año'] ?? date('Y');
$title = 'Informes - ONG Gestión';
$pageTitle = 'Informes y Reportes';
$moneda = config('simbolo_moneda', '$');

$beneficiario = new Beneficiario();
$beneficiarioStats = $beneficiario->getEstadisticas();

$voluntario = new Voluntario();
$voluntarioStats = $voluntario->getEstadisticas();

$donacion = new Donacion();
$donacionStats = $donacion->getEstadisticas();

$transaccion = new Transaccion();
$finanzasStats = $transaccion->getTotales($año);

$inventario = new Inventario();
$inventarioStats = $inventario->getEstadisticas();

$model = new Proyecto();
$proyectos = $model->getAll();

ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'ONG Gestión' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-dark: #3730a3;
            --secondary: #64748b;
            --success: #10b981;
            --success-light: #34d399;
            --warning: #f59e0b;
            --warning-light: #fbbf24;
            --danger: #ef4444;
            --danger-light: #f87171;
            --info: #06b6d4;
            --info-light: #22d3ee;
            --dark: #1e293b;
            --dark-light: #334155;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --white: #ffffff;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            min-height: 100vh;
            color: var(--dark);
        }
        
        .dashboard-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .page-header .breadcrumb {
            font-size: 0.875rem;
            color: var(--secondary);
        }
        
        .page-header .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .page-header .breadcrumb a:hover {
            color: var(--primary-dark);
        }
        
        .filter-card {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
            border: 1px solid var(--gray-200);
        }
        
        .filter-card .form-select {
            border: 2px solid var(--gray-200);
            border-radius: 0.5rem;
            padding: 0.625rem 1rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .filter-card .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .filter-card .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            padding: 0.625rem 1.5rem;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        
        .filter-card .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        
        .stat-card.primary::before { background: linear-gradient(180deg, var(--primary), var(--primary-light)); }
        .stat-card.success::before { background: linear-gradient(180deg, var(--success), var(--success-light)); }
        .stat-card.info::before { background: linear-gradient(180deg, var(--info), var(--info-light)); }
        .stat-card.warning::before { background: linear-gradient(180deg, var(--warning), var(--warning-light)); }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }
        
        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }
        
        .stat-card.primary .stat-icon { background: rgba(79, 70, 229, 0.1); color: var(--primary); }
        .stat-card.success .stat-icon { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-card.info .stat-icon { background: rgba(6, 182, 212, 0.1); color: var(--info); }
        .stat-card.warning .stat-icon { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        
        .stat-card h5 {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--secondary);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-card h3 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .content-card {
            background: var(--white);
            border-radius: 1rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }
        
        .content-card .card-header {
            background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .content-card .card-header h5 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }
        
        .content-card .card-body {
            padding: 1.5rem;
        }
        
        .data-table {
            width: 100%;
        }
        
        .data-table tr {
            border-bottom: 1px solid var(--gray-100);
            transition: background-color 0.2s;
        }
        
        .data-table tr:last-child {
            border-bottom: none;
        }
        
        .data-table tr:hover {
            background-color: var(--gray-50);
        }
        
        .data-table th {
            font-weight: 600;
            color: var(--secondary);
            font-size: 0.875rem;
            padding: 0.75rem 0;
        }
        
        .data-table td {
            padding: 0.75rem 0;
            font-weight: 500;
        }
        
        .badge {
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-secondary { background: rgba(100, 116, 139, 0.1); color: var(--secondary); }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        
        .table-responsive {
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
            font-size: 0.875rem;
        }
        
        .table thead th {
            background: var(--gray-50);
            border-bottom: 2px solid var(--gray-200);
            font-weight: 600;
            color: var(--dark);
            padding: 1rem;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-100);
        }
        
        .table tbody tr:hover {
            background-color: var(--gray-50);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--secondary);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .dashboard-content {
                padding: 1rem;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <div class="dashboard-content fade-in">
        <div class="page-header">
            <h1><i class="fas fa-chart-line me-2"></i><?= $pageTitle ?></h1>
            <nav class="breadcrumb">
                <a href="<?= base_url('index.php') ?>">Dashboard</a>
                <span class="mx-2">/</span>
                <span>Informes</span>
            </nav>
        </div>

        <div class="filter-card">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-auto">
                    <label class="form-label fw-semibold">Año de Informe</label>
                    <select name="año" class="form-select">
                        <?php for($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                            <option value="<?= $i ?>" <?= $año == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Generar Informe
                    </button>
                </div>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h5>Beneficiarios Activos</h5>
                <h3><?= number_format($beneficiarioStats['activos'] ?? 0) ?></h3>
            </div>
            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h5>Voluntarios Activos</h5>
                <h3><?= number_format($voluntarioStats['activos'] ?? 0) ?></h3>
            </div>
            <div class="stat-card info">
                <div class="stat-icon">
                    <i class="fas fa-donate"></i>
                </div>
                <h5>Donaciones Recibidas</h5>
                <h3><?= $moneda ?><?= number_format($donacionStats['total_recibidas'] ?? 0, 0, ',', '.') ?></h3>
            </div>
            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <h5>Balance Anual</h5>
                <h3><?= $moneda ?><?= number_format($finanzasStats['balance'] ?? 0, 0, ',', '.') ?></h3>
            </div>
        </div>

        <div class="content-grid">
            <div class="content-card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-pie me-2"></i>Resumen Financiero - <?= $año ?></h5>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <tr>
                            <th><i class="fas fa-arrow-up text-success me-2"></i>Total Ingresos</th>
                            <td class="text-end">
                                <span class="text-success fw-bold"><?= $moneda ?><?= number_format($finanzasStats['ingreso'] ?? 0, 0, ',', '.') ?></span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-arrow-down text-danger me-2"></i>Total Gastos</th>
                            <td class="text-end">
                                <span class="text-danger fw-bold"><?= $moneda ?><?= number_format($finanzasStats['gasto'] ?? 0, 0, ',', '.') ?></span>
                            </td>
                        </tr>
                        <tr style="background: var(--gray-50);">
                            <th class="pt-3"><i class="fas fa-balance-scale me-2"></i>Balance</th>
                            <td class="text-end pt-3">
                                <span class="fw-bold fs-5 <?= ($finanzasStats['balance'] ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $moneda ?><?= number_format($finanzasStats['balance'] ?? 0, 0, ',', '.') ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h5><i class="fas fa-boxes me-2"></i>Estado del Inventario</h5>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <tr>
                            <th><i class="fas fa-cubes text-primary me-2"></i>Total Items</th>
                            <td class="text-end fw-bold"><?= number_format($inventarioStats['total_items'] ?? 0) ?></td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-dollar-sign text-success me-2"></i>Valor Total</th>
                            <td class="text-end">
                                <span class="text-success fw-bold"><?= $moneda ?><?= number_format($inventarioStats['total_valor'] ?? 0, 0, ',', '.') ?></span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-check-circle text-info me-2"></i>Items en Stock</th>
                            <td class="text-end fw-bold"><?= number_format($inventarioStats['en_stock'] ?? 0) ?></td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-exclamation-triangle text-warning me-2"></i>Items Bajo Mínimo</th>
                            <td class="text-end">
                                <span class="badge badge-warning"><?= number_format($inventarioStats['bajo_minimo'] ?? 0) ?></span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-project-diagram me-2"></i>Proyectos Activos</h5>
                <span class="badge bg-primary"><?= count($proyectos) ?> proyectos</span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($proyectos)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                <th><i class="fas fa-folder me-2"></i>Nombre</th>
                                <th><i class="fas fa-toggle-on me-2"></i>Estado</th>
                                <th><i class="fas fa-calendar me-2"></i>Inicio</th>
                                <th><i class="fas fa-calendar-check me-2"></i>Fin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($proyectos as $p): ?>
                            <tr>
                                <td><span class="text-muted">#<?= $p['id'] ?></span></td>
                                <td class="fw-semibold"><?= htmlspecialchars($p['nombre']) ?></td>
                                <td>
                                    <?php 
                                    $estadoColors = [
                                        'activo' => 'success',
                                        'planificacion' => 'warning',
                                        'completado' => 'info',
                                        'cancelado' => 'danger'
                                    ];
                                    $color = $estadoColors[$p['estado']] ?? 'secondary';
                                    ?>
                                    <span class="badge badge-<?= $color ?>"><?= ucfirst($p['estado']) ?></span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($p['fecha_inicio'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($p['fecha_fin'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>No hay proyectos registrados</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const flash = <?= json_encode(flash()) ?>;
            if (flash) {
                Swal.fire({
                    icon: flash.type === 'success' ? 'success' : 'error',
                    title: flash.message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end'
                });
            }
        });
    </script>
</body>
</html>
<?php
$content = ob_get_clean();
echo $content;
