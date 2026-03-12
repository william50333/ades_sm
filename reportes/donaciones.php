<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Donacion();
$donaciones = $model->getAll();
$stats = $model->getEstadisticas();
$moneda = config('simbolo_moneda', '$');

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Donaciones', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Donaciones');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(60, 8, 'Total Recibido:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $moneda . number_format($stats['total_recibidas'], 0), 1, 1, 'R', 0);
    $pdf->Cell(60, 8, 'Total Pendiente:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $moneda . number_format($stats['total_pendientes'], 0), 1, 1, 'R', 0);
    $pdf->Cell(60, 8, 'Total Donaciones:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, count($donaciones), 1, 1, 'R', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Donaciones', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Fecha', 'Donante', 'Tipo', 'Monto', 'Método', 'Proyecto', 'Estado'];
    $widths = [10, 20, 45, 20, 25, 25, 35, 22];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($donaciones as $d) {
        $pdf->Cell($widths[0], 7, $d['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, date('d/m/Y', strtotime($d['fecha'])), 1, 0, 'C');
        $pdf->Cell($widths[2], 7, substr($d['donante_nombre'] ?? 'Anónimo', 0, 22), 1, 0, 'L');
        $pdf->Cell($widths[3], 7, substr($d['tipo'], 0, 8), 1, 0, 'L');
        $pdf->Cell($widths[4], 7, $moneda . number_format($d['monto'], 0), 1, 0, 'R');
        $pdf->Cell($widths[5], 7, substr($d['metodo_pago'] ?? 'N/A', 0, 12), 1, 0, 'L');
        $pdf->Cell($widths[6], 7, substr($d['proyecto_nombre'] ?? '-', 0, 18), 1, 0, 'L');
        
        $estadoColor = ['confirmada' => [16, 185, 129], 'pendiente' => [245, 158, 11], 'cancelada' => [100, 116, 139]];
        $color = $estadoColor[$d['estado']] ?? [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[7], 7, ucfirst($d['estado']), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('donaciones_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=donaciones_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Fecha</th><th>Donante</th><th>Tipo</th><th>Monto</th><th>Método</th><th>Proyecto</th><th>Estado</th>';
echo '</tr>';

foreach ($donaciones as $d) {
    echo '<tr>';
    echo '<td>' . $d['id'] . '</td>';
    echo '<td>' . $d['fecha'] . '</td>';
    echo '<td>' . ($d['donante_nombre'] ?? 'Anónimo') . '</td>';
    echo '<td>' . $d['tipo'] . '</td>';
    echo '<td>' . number_format($d['monto'], 2) . '</td>';
    echo '<td>' . ($d['metodo_pago'] ?? '') . '</td>';
    echo '<td>' . ($d['proyecto_nombre'] ?? '') . '</td>';
    echo '<td>' . $d['estado'] . '</td>';
    echo '</tr>';
}

echo '</table>';
