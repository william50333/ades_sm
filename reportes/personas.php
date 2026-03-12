<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Persona();
$personas = $model->getAll();

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Personas', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Personas');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(50, 8, 'Total Personas:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, count($personas), 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Activas:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, count(array_filter($personas, fn($p) => $p['activo'] == 1)), 1, 1, 'L', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Personas', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Nombres', 'Apellidos', 'Documento', 'Email', 'Teléfono', 'Ciudad', 'Tipo', 'Estado'];
    $widths = [10, 35, 35, 30, 40, 25, 25, 20, 18];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($personas as $p) {
        $pdf->Cell($widths[0], 7, $p['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, substr($p['nombres'], 0, 15), 1, 0, 'L');
        $pdf->Cell($widths[2], 7, substr($p['apellidos'], 0, 15), 1, 0, 'L');
        $pdf->Cell($widths[3], 7, $p['tipo_documento'] . ' ' . $p['numero_documento'], 1, 0, 'L');
        $pdf->Cell($widths[4], 7, substr($p['email'] ?? '', 0, 18), 1, 0, 'L');
        $pdf->Cell($widths[5], 7, $p['telefono'], 1, 0, 'L');
        $pdf->Cell($widths[6], 7, substr($p['ciudad'] ?? 'N/A', 0, 10), 1, 0, 'L');
        $pdf->Cell($widths[7], 7, substr($p['tipo_persona'], 0, 8), 1, 0, 'L');
        
        $color = $p['activo'] ? [16, 185, 129] : [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[8], 7, $p['activo'] ? 'Activo' : 'Inactivo', 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('personas_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=personas_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Nombres</th><th>Apellidos</th><th>Tipo Doc</th><th>Número Doc</th><th>Email</th><th>Teléfono</th><th>Ciudad</th><th>Tipo</th><th>Estado</th>';
echo '</tr>';

foreach ($personas as $p) {
    echo '<tr>';
    echo '<td>' . $p['id'] . '</td>';
    echo '<td>' . $p['nombres'] . '</td>';
    echo '<td>' . $p['apellidos'] . '</td>';
    echo '<td>' . $p['tipo_documento'] . '</td>';
    echo '<td>' . $p['numero_documento'] . '</td>';
    echo '<td>' . ($p['email'] ?? '') . '</td>';
    echo '<td>' . $p['telefono'] . '</td>';
    echo '<td>' . ($p['ciudad'] ?? '') . '</td>';
    echo '<td>' . $p['tipo_persona'] . '</td>';
    echo '<td>' . ($p['activo'] ? 'Activo' : 'Inactivo') . '</td>';
    echo '</tr>';
}

echo '</table>';
