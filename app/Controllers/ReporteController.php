<?php
require_once 'app/bootstrap.php';

class ReporteController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('generar_reportes', 'index.php');
        
        $año = $_GET['año'] ?? date('Y');
        
        $beneficiario = new Beneficiario();
        $beneficiarioStats = $beneficiario->getEstadisticas();
        
        $voluntario = new Voluntario();
        $voluntarioStats = $voluntario->getEstadisticas();
        
        $donacion = new Donacion();
        $donacionStats = $donacion->getEstadisticas();
        
        $transaccion = new Transaccion();
        $finanzasTotales = $transaccion->getTotales($año);
        
        $this->view('reportes/index', compact('año', 'beneficiarioStats', 'voluntarioStats', 'donacionStats', 'finanzasTotales'));
    }
    
    public function beneficiarios() {
        $this->requireAuth();
        $this->requirePermission('generar_reportes');
        
        $model = new Beneficiario();
        $beneficiarios = $model->getAll();
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename=beneficiarios_' . date('Ymd') . '.xls');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        echo '<table border="1">';
        echo '<tr><th>ID</th><th>Nombres</th><th>Apellidos</th><th>Tipo Doc</th><th>Número Doc</th><th>Teléfono</th><th>Ciudad</th><th>Tipo</th><th>Estado</th><th>Fecha Ingreso</th></tr>';
        
        foreach ($beneficiarios as $b) {
            echo '<tr>';
            echo '<td>' . $b['id'] . '</td>';
            echo '<td>' . $b['nombres'] . '</td>';
            echo '<td>' . $b['apellidos'] . '</td>';
            echo '<td>' . $b['tipo_documento'] . '</td>';
            echo '<td>' . $b['numero_documento'] . '</td>';
            echo '<td>' . $b['telefono'] . '</td>';
            echo '<td>' . $b['ciudad'] . '</td>';
            echo '<td>' . $b['tipo_beneficiario'] . '</td>';
            echo '<td>' . $b['estado'] . '</td>';
            echo '<td>' . $b['fecha_ingreso'] . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        exit;
    }
    
    public function finanzas() {
        $this->requireAuth();
        $this->requirePermission('generar_reportes');
        
        $año = $_GET['año'] ?? date('Y');
        
        $transaccion = new Transaccion();
        $transacciones = $transaccion->getAll(['fecha_inicio' => "{$año}-01-01", 'fecha_fin' => "{$año}-12-31"]);
        $totales = $transaccion->getTotales($año);
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename=finanzas_' . $año . '.xls');
        
        echo '<h2>Reporte Financiero - ' . $año . '</h2>';
        echo '<h3>Totales</h3>';
        echo '<p>Ingresos: $' . number_format($totales['ingreso'], 2) . '</p>';
        echo '<p>Gastos: $' . number_format($totales['gasto'], 2) . '</p>';
        echo '<p>Balance: $' . number_format($totales['balance'], 2) . '</p>';
        
        echo '<h3>Detalle de Transacciones</h3>';
        echo '<table border="1">';
        echo '<tr><th>Fecha</th><th>Tipo</th><th>Categoría</th><th>Descripción</th><th>Monto</th><th>Estado</th></tr>';
        
        foreach ($transacciones as $t) {
            echo '<tr>';
            echo '<td>' . $t['fecha'] . '</td>';
            echo '<td>' . ucfirst($t['tipo']) . '</td>';
            echo '<td>' . $t['categoria_nombre'] . '</td>';
            echo '<td>' . $t['descripcion'] . '</td>';
            echo '<td>$' . number_format($t['monto'], 2) . '</td>';
            echo '<td>' . $t['estado'] . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        exit;
    }
    
    public function voluntarios() {
        $this->requireAuth();
        $this->requirePermission('generar_reportes');
        
        $model = new Voluntario();
        $voluntarios = $model->getAll();
        $horasStats = (new HorasVoluntario())->getEstadisticas();
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename=voluntarios_' . date('Ymd') . '.xls');
        
        echo '<h2>Reporte de Voluntarios</h2>';
        echo '<p>Total Horas Año: ' . $horasStats['total_horas'] . '</p>';
        
        echo '<table border="1">';
        echo '<tr><th>ID</th><th>Nombres</th><th>Apellidos</th><th>Email</th><th>Teléfono</th><th>Profesión</th><th>Horas/Mes</th><th>Estado</th><th>Fecha Ingreso</th></tr>';
        
        foreach ($voluntarios as $v) {
            echo '<tr>';
            echo '<td>' . $v['id'] . '</td>';
            echo '<td>' . $v['nombres'] . '</td>';
            echo '<td>' . $v['apellidos'] . '</td>';
            echo '<td>' . $v['email'] . '</td>';
            echo '<td>' . $v['telefono'] . '</td>';
            echo '<td>' . $v['profesion'] . '</td>';
            echo '<td>' . $v['horas_mes'] . '</td>';
            echo '<td>' . $v['estado'] . '</td>';
            echo '<td>' . $v['fecha_ingreso'] . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        exit;
    }
    
    public function inventario() {
        $this->requireAuth();
        $this->requirePermission('generar_reportes');
        
        $model = new Inventario();
        $items = $model->getAll();
        $stats = $model->getEstadisticas();
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename=inventario_' . date('Ymd') . '.xls');
        
        echo '<h2>Reporte de Inventario</h2>';
        echo '<p>Total Items: ' . $stats['total_items'] . '</p>';
        echo '<p>Valor Total: $' . number_format($stats['total_valor'], 2) . '</p>';
        
        echo '<table border="1">';
        echo '<tr><th>Código</th><th>Nombre</th><th>Categoría</th><th>Cantidad</th><th>Mínima</th><th>Ubicación</th><th>Estado</th><th>Costo Unit.</th></tr>';
        
        foreach ($items as $i) {
            echo '<tr>';
            echo '<td>' . $i['codigo'] . '</td>';
            echo '<td>' . $i['nombre'] . '</td>';
            echo '<td>' . $i['categoria_nombre'] . '</td>';
            echo '<td>' . $i['cantidad_actual'] . '</td>';
            echo '<td>' . $i['cantidad_minima'] . '</td>';
            echo '<td>' . $i['ubicacion'] . '</td>';
            echo '<td>' . $i['estado'] . '</td>';
            echo '<td>$' . number_format($i['costo_unitario'], 2) . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        exit;
    }
}
