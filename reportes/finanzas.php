<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$año = $_GET['año'] ?? date('Y');

$model = new Transaccion();
$transacciones = $model->getAll(['fecha_inicio' => "{$año}-01-01", 'fecha_fin' => "{$año}-12-31"]);
$totales = $model->getTotales($año);
$moneda = config('simbolo_moneda', '$');

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte Financiero - ' . $año, 0, true, 'L', 0);
            $this->Ln(5);
        }
        
        public function Footer() {
            $this->SetY(-15);
            $this->SetFont('helvetica', 'I', 8);
            $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . ' de ' . $this->getAliasNbPages(), 0, false, 'C');
        }
    }
    
    $pdf = new MYPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('ONG Gestión');
    $pdf->SetAuthor('ONG Gestión');
    $pdf->SetTitle('Reporte Financiero ' . $año);
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen del Año ' . $año, 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(60, 8, 'Total Ingresos:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $moneda . number_format($totales['ingreso'], 0), 1, 1, 'R', 0);
    $pdf->Cell(60, 8, 'Total Gastos:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $moneda . number_format($totales['gasto'], 0), 1, 1, 'R', 0);
    $pdf->SetFillColor(220, 220, 220);
    $pdf->Cell(60, 8, 'Balance:', 1, 0, 'L', 1);
    $pdf->SetFont('helvetica', 'B', 10);
    $balanceColor = $totales['balance'] >= 0 ? [16, 185, 129] : [239, 68, 68];
    $pdf->SetTextColor($balanceColor[0], $balanceColor[1], $balanceColor[2]);
    $pdf->Cell(40, 8, $moneda . number_format($totales['balance'], 0), 1, 1, 'R', 0);
    $pdf->SetTextColor(0, 0, 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Transacciones', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Fecha', 'Tipo', 'Categoría', 'Descripción', 'Monto', 'Proyecto', 'Estado'];
    $widths = [10, 20, 18, 30, 50, 25, 35, 20];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($transacciones as $t) {
        $pdf->Cell($widths[0], 7, $t['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, date('d/m/Y', strtotime($t['fecha'])), 1, 0, 'C');
        
        $color = $t['tipo'] == 'ingreso' ? [16, 185, 129] : [239, 68, 68];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[2], 7, ucfirst($t['tipo']), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        
        $pdf->Cell($widths[3], 7, substr($t['categoria_nombre'], 0, 12), 1, 0, 'L');
        $pdf->Cell($widths[4], 7, substr($t['descripcion'], 0, 25), 1, 0, 'L');
        
        $pdf->SetTextColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[5], 7, $moneda . number_format($t['monto'], 0), 1, 0, 'R');
        $pdf->SetTextColor(0, 0, 0);
        
        $pdf->Cell($widths[6], 7, substr($t['proyecto_nombre'] ?? '-', 0, 15), 1, 0, 'L');
        
        $estadoColor = ['aprobado' => [16, 185, 129], 'pendiente' => [245, 158, 11], 'rechazado' => [239, 68, 68]];
        $color = $estadoColor[$t['estado']] ?? [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[7], 7, ucfirst($t['estado']), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('finanzas_' . $año . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=finanzas_' . $año . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<h2>Reporte Financiero - ' . $año . '</h2>';
echo '<h3>Resumen</h3>';
echo '<p><strong>Ingresos:</strong> ' . $moneda . number_format($totales['ingreso'], 2) . '</p>';
echo '<p><strong>Gastos:</strong> ' . $moneda . number_format($totales['gasto'], 2) . '</p>';
echo '<p><strong>Balance:</strong> ' . $moneda . number_format($totales['balance'], 2) . '</p>';

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Fecha</th><th>Tipo</th><th>Categoría</th><th>Descripción</th><th>Monto</th><th>Proyecto</th><th>Estado</th>';
echo '</tr>';

foreach ($transacciones as $t) {
    echo '<tr>';
    echo '<td>' . $t['id'] . '</td>';
    echo '<td>' . $t['fecha'] . '</td>';
    echo '<td>' . $t['tipo'] . '</td>';
    echo '<td>' . $t['categoria_nombre'] . '</td>';
    echo '<td>' . $t['descripcion'] . '</td>';
    echo '<td>' . number_format($t['monto'], 2) . '</td>';
    echo '<td>' . ($t['proyecto_nombre'] ?? '') . '</td>';
    echo '<td>' . $t['estado'] . '</td>';
    echo '</tr>';
}

echo '</table>';
