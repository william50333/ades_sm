<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Donante();
$donantes = $model->getAll();
$stats = $model->getEstadisticas();

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Donantes', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Donantes');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(50, 8, 'Total Donantes:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $stats['total'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Donantes Activos:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $stats['activos'], 1, 1, 'L', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Donantes', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Tipo', 'Nombre/Razón Social', 'NIT', 'Email', 'Teléfono', 'Ciudad', 'Frecuencia', 'Estado'];
    $widths = [10, 20, 45, 25, 40, 25, 25, 20, 18];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($donantes as $d) {
        $pdf->Cell($widths[0], 7, $d['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, substr($d['tipo_donante'], 0, 8), 1, 0, 'L');
        $pdf->Cell($widths[2], 7, substr($d['nombres'] ?: $d['razon_social'], 0, 22), 1, 0, 'L');
        $pdf->Cell($widths[3], 7, $d['nit'], 1, 0, 'L');
        $pdf->Cell($widths[4], 7, substr($d['email'], 0, 20), 1, 0, 'L');
        $pdf->Cell($widths[5], 7, $d['telefono'], 1, 0, 'L');
        $pdf->Cell($widths[6], 7, substr($d['ciudad'] ?? 'N/A', 0, 10), 1, 0, 'L');
        $pdf->Cell($widths[7], 7, substr($d['frecuencia_donacion'], 0, 8), 1, 0, 'L');
        
        $color = $d['activo'] ? [16, 185, 129] : [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[8], 7, $d['activo'] ? 'Activo' : 'Inactivo', 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('donantes_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=donantes_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Tipo</th><th>Nombre/Razón Social</th><th>NIT</th><th>Email</th><th>Teléfono</th><th>Ciudad</th><th>País</th><th>Frecuencia</th><th>Estado</th>';
echo '</tr>';

foreach ($donantes as $d) {
    echo '<tr>';
    echo '<td>' . $d['id'] . '</td>';
    echo '<td>' . $d['tipo_donante'] . '</td>';
    echo '<td>' . ($d['nombres'] ?: $d['razon_social']) . '</td>';
    echo '<td>' . $d['nit'] . '</td>';
    echo '<td>' . $d['email'] . '</td>';
    echo '<td>' . $d['telefono'] . '</td>';
    echo '<td>' . ($d['ciudad'] ?? '') . '</td>';
    echo '<td>' . ($d['pais'] ?? '') . '</td>';
    echo '<td>' . $d['frecuencia_donacion'] . '</td>';
    echo '<td>' . ($d['activo'] ? 'Activo' : 'Inactivo') . '</td>';
    echo '</tr>';
}

echo '</table>';
