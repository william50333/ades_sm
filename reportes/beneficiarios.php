<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Beneficiario();
$beneficiarios = $model->getAll();

$title = 'Reporte de Beneficiarios';

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Beneficiarios', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Beneficiarios');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $stats = $model->getEstadisticas();
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(60, 8, 'Total Beneficiarios:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $stats['total'], 1, 1, 'L', 0);
    $pdf->Cell(60, 8, 'Activos:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $stats['activos'], 1, 1, 'L', 0);
    $pdf->Cell(60, 8, 'Inactivos:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $stats['inactivos'], 1, 1, 'L', 0);
    $pdf->Cell(60, 8, 'Egresados:', 1, 0, 'L', 1);
    $pdf->Cell(40, 8, $stats['egresados'], 1, 1, 'L', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Beneficiarios', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Nombres', 'Apellidos', 'Documento', 'Ciudad', 'Tipo', 'Estado', 'Fecha Ingreso'];
    $widths = [10, 40, 40, 35, 30, 25, 20, 30];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($beneficiarios as $b) {
        $pdf->Cell($widths[0], 7, $b['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, substr($b['nombres'], 0, 18), 1, 0, 'L');
        $pdf->Cell($widths[2], 7, substr($b['apellidos'], 0, 18), 1, 0, 'L');
        $pdf->Cell($widths[3], 7, $b['tipo_documento'] . ' ' . $b['numero_documento'], 1, 0, 'L');
        $pdf->Cell($widths[4], 7, substr($b['ciudad'], 0, 12), 1, 0, 'L');
        $pdf->Cell($widths[5], 7, substr($b['tipo_beneficiario'], 0, 10), 1, 0, 'L');
        
        $estadoColor = ['activo' => [16, 185, 129], 'inactivo' => [245, 158, 11], 'egresado' => [100, 116, 139]];
        $color = $estadoColor[$b['estado']] ?? [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[6], 7, ucfirst($b['estado']), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        
        $pdf->Cell($widths[7], 7, date('d/m/Y', strtotime($b['fecha_ingreso'])), 1, 1, 'C');
    }
    
    $pdf->Output('beneficiarios_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=beneficiarios_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Nombres</th><th>Apellidos</th><th>Tipo Doc</th><th>Número Doc</th><th>Teléfono</th><th>Email</th><th>Ciudad</th><th>Tipo</th><th>Estado</th><th>Fecha Ingreso</th>';
echo '</tr>';

foreach ($beneficiarios as $b) {
    echo '<tr>';
    echo '<td>' . $b['id'] . '</td>';
    echo '<td>' . $b['nombres'] . '</td>';
    echo '<td>' . $b['apellidos'] . '</td>';
    echo '<td>' . $b['tipo_documento'] . '</td>';
    echo '<td>' . $b['numero_documento'] . '</td>';
    echo '<td>' . $b['telefono'] . '</td>';
    echo '<td>' . ($b['email'] ?? '') . '</td>';
    echo '<td>' . $b['ciudad'] . '</td>';
    echo '<td>' . $b['tipo_beneficiario'] . '</td>';
    echo '<td>' . $b['estado'] . '</td>';
    echo '<td>' . $b['fecha_ingreso'] . '</td>';
    echo '</tr>';
}

echo '</table>';
