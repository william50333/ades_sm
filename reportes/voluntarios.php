<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Voluntario();
$voluntarios = $model->getAll();
$stats = $model->getEstadisticas();

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Voluntarios', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Voluntarios');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(50, 8, 'Total Voluntarios:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $stats['total'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Voluntarios Activos:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $stats['activos'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Horas por Mes:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $stats['horas_mes'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Horas Totales:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $stats['total_horas'] ?? 0, 1, 1, 'L', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Voluntarios', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Nombres', 'Apellidos', 'Documento', 'Email', 'Teléfono', 'Profesión', 'Horas/Mes', 'Estado'];
    $widths = [10, 30, 30, 30, 35, 25, 30, 20, 20];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($voluntarios as $v) {
        $pdf->Cell($widths[0], 7, $v['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, substr($v['nombres'], 0, 12), 1, 0, 'L');
        $pdf->Cell($widths[2], 7, substr($v['apellidos'], 0, 12), 1, 0, 'L');
        $pdf->Cell($widths[3], 7, $v['tipo_documento'] . ' ' . $v['numero_documento'], 1, 0, 'L');
        $pdf->Cell($widths[4], 7, substr($v['email'], 0, 18), 1, 0, 'L');
        $pdf->Cell($widths[5], 7, $v['telefono'], 1, 0, 'L');
        $pdf->Cell($widths[6], 7, substr($v['profesion'], 0, 12), 1, 0, 'L');
        $pdf->Cell($widths[7], 7, $v['horas_mes'], 1, 0, 'C');
        
        $color = $v['estado'] == 'activo' ? [16, 185, 129] : [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[8], 7, ucfirst($v['estado']), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('voluntarios_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=voluntarios_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Nombres</th><th>Apellidos</th><th>Tipo Doc</th><th>Número Doc</th><th>Email</th><th>Teléfono</th><th>Profesión</th><th>Horas/Mes</th><th>Estado</th><th>Fecha Ingreso</th>';
echo '</tr>';

foreach ($voluntarios as $v) {
    echo '<tr>';
    echo '<td>' . $v['id'] . '</td>';
    echo '<td>' . $v['nombres'] . '</td>';
    echo '<td>' . $v['apellidos'] . '</td>';
    echo '<td>' . $v['tipo_documento'] . '</td>';
    echo '<td>' . $v['numero_documento'] . '</td>';
    echo '<td>' . $v['email'] . '</td>';
    echo '<td>' . $v['telefono'] . '</td>';
    echo '<td>' . $v['profesion'] . '</td>';
    echo '<td>' . $v['horas_mes'] . '</td>';
    echo '<td>' . $v['estado'] . '</td>';
    echo '<td>' . $v['fecha_ingreso'] . '</td>';
    echo '</tr>';
}

echo '</table>';
