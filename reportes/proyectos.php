<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Proyecto();
$proyectos = $model->getAll();

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Proyectos', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Proyectos');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $estados = ['activo' => 0, 'planificacion' => 0, 'pausado' => 0, 'completado' => 0, 'cancelado' => 0];
    foreach ($proyectos as $p) {
        if (isset($estados[$p['estado']])) $estados[$p['estado']]++;
    }
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(50, 8, 'Total Proyectos:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, count($proyectos), 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Proyectos Activos:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $estados['activo'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'En Planificación:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $estados['planificacion'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Completados:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $estados['completado'], 1, 1, 'L', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Proyectos', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Nombre', 'Presupuesto', 'Fondos', 'Inicio', 'Fin', 'Estado'];
    $widths = [10, 50, 30, 30, 25, 25, 25];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($proyectos as $p) {
        $pdf->Cell($widths[0], 7, $p['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, substr($p['nombre'], 0, 25), 1, 0, 'L');
        $pdf->Cell($widths[2], 7, '$' . number_format($p['presupuesto'], 0), 1, 0, 'R');
        $pdf->Cell($widths[3], 7, '$' . number_format($p['fondos'], 0), 1, 0, 'R');
        $pdf->Cell($widths[4], 7, date('d/m/Y', strtotime($p['fecha_inicio'])), 1, 0, 'C');
        $pdf->Cell($widths[5], 7, date('d/m/Y', strtotime($p['fecha_fin'])), 1, 0, 'C');
        
        $estadoColor = ['activo' => [16, 185, 129], 'planificacion' => [100, 116, 139], 'pausado' => [245, 158, 11], 'completado' => [6, 182, 212], 'cancelado' => [239, 68, 68]];
        $color = $estadoColor[$p['estado']] ?? [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[6], 7, ucfirst($p['estado']), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('proyectos_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=proyectos_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Nombre</th><th>Descripción</th><th>Presupuesto</th><th>Fondos</th><th>Fecha Inicio</th><th>Fecha Fin</th><th>Estado</th>';
echo '</tr>';

foreach ($proyectos as $p) {
    echo '<tr>';
    echo '<td>' . $p['id'] . '</td>';
    echo '<td>' . $p['nombre'] . '</td>';
    echo '<td>' . ($p['descripcion'] ?? '') . '</td>';
    echo '<td>' . number_format($p['presupuesto'], 2) . '</td>';
    echo '<td>' . number_format($p['fondos'], 2) . '</td>';
    echo '<td>' . $p['fecha_inicio'] . '</td>';
    echo '<td>' . $p['fecha_fin'] . '</td>';
    echo '<td>' . $p['estado'] . '</td>';
    echo '</tr>';
}

echo '</table>';
