<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Inventario();
$items = $model->getAll();
$stats = $model->getEstadisticas();
$moneda = config('simbolo_moneda', '$');

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Inventario', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Inventario');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(60, 8, 'Total Items:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $stats['total_items'], 1, 1, 'L', 0);
    $pdf->Cell(60, 8, 'Valor Total:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $moneda . number_format($stats['total_valor'], 0), 1, 1, 'L', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle del Inventario', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['Código', 'Nombre', 'Categoría', 'Cantidad', 'Mínima', 'Ubicación', 'Costo', 'Estado'];
    $widths = [25, 45, 30, 18, 18, 30, 25, 22];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($items as $i) {
        $pdf->Cell($widths[0], 7, $i['codigo'], 1, 0, 'L');
        $pdf->Cell($widths[1], 7, substr($i['nombre'], 0, 22), 1, 0, 'L');
        $pdf->Cell($widths[2], 7, substr($i['categoria_nombre'] ?? '-', 0, 14), 1, 0, 'L');
        $pdf->Cell($widths[3], 7, $i['cantidad_actual'], 1, 0, 'C');
        $pdf->Cell($widths[4], 7, $i['cantidad_minima'], 1, 0, 'C');
        $pdf->Cell($widths[5], 7, substr($i['ubicacion'] ?? '-', 0, 14), 1, 0, 'L');
        $pdf->Cell($widths[6], 7, $moneda . number_format($i['costo_unitario'], 0), 1, 0, 'R');
        
        $estadoColor = ['disponible' => [16, 185, 129], 'en_uso' => [245, 158, 11], 'dañado' => [239, 68, 68]];
        $color = $estadoColor[$i['estado']] ?? [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[7], 7, ucfirst($i['estado']), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('inventario_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=inventario_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<h2>Reporte de Inventario</h2>';
echo '<p><strong>Total Items:</strong> ' . $stats['total_items'] . '</p>';
echo '<p><strong>Valor Total:</strong> ' . $moneda . number_format($stats['total_valor'], 2) . '</p>';

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>Código</th><th>Nombre</th><th>Categoría</th><th>Cantidad</th><th>Mínima</th><th>Ubicación</th><th>Costo Unitario</th><th>Estado</th>';
echo '</tr>';

foreach ($items as $i) {
    echo '<tr>';
    echo '<td>' . $i['codigo'] . '</td>';
    echo '<td>' . $i['nombre'] . '</td>';
    echo '<td>' . ($i['categoria_nombre'] ?? '') . '</td>';
    echo '<td>' . $i['cantidad_actual'] . '</td>';
    echo '<td>' . $i['cantidad_minima'] . '</td>';
    echo '<td>' . ($i['ubicacion'] ?? '') . '</td>';
    echo '<td>' . number_format($i['costo_unitario'], 2) . '</td>';
    echo '<td>' . $i['estado'] . '</td>';
    echo '</tr>';
}

echo '</table>';
