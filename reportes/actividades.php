<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('generar_reportes')) { redirect('index.php'); }

$format = $_GET['format'] ?? 'excel';
$model = new Actividad();
$actividades = $model->getAll();

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Reporte de Actividades', 0, true, 'L', 0);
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
    $pdf->SetTitle('Reporte de Actividades');
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $estados = ['programada' => 0, 'en_progreso' => 0, 'completada' => 0, 'cancelada' => 0];
    foreach ($actividades as $a) {
        if (isset($estados[$a['estado']])) $estados[$a['estado']]++;
    }
    
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Resumen General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(50, 8, 'Total Actividades:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, count($actividades), 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Programadas:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $estados['programada'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'En Progreso:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $estados['en_progreso'], 1, 1, 'L', 0);
    $pdf->Cell(50, 8, 'Completadas:', 1, 0, 'L', 1);
    $pdf->Cell(30, 8, $estados['completada'], 1, 1, 'L', 0);
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Detalle de Actividades', 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(79, 70, 229);
    $pdf->SetTextColor(255, 255, 255);
    
    $headers = ['ID', 'Nombre', 'Proyecto', 'Fecha', 'Hora', 'Lugar', 'Tipo', 'Estado'];
    $widths = [10, 40, 35, 25, 18, 30, 20, 25];
    
    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);
    
    foreach ($actividades as $a) {
        $pdf->Cell($widths[0], 7, $a['id'], 1, 0, 'C');
        $pdf->Cell($widths[1], 7, substr($a['nombre'], 0, 18), 1, 0, 'L');
        $pdf->Cell($widths[2], 7, substr($a['proyecto_nombre'] ?? 'Sin proyecto', 0, 15), 1, 0, 'L');
        $pdf->Cell($widths[3], 7, date('d/m/Y', strtotime($a['fecha'])), 1, 0, 'C');
        $pdf->Cell($widths[4], 7, $a['hora'] ?? 'N/A', 1, 0, 'C');
        $pdf->Cell($widths[5], 7, substr($a['lugar'] ?? 'N/A', 0, 12), 1, 0, 'L');
        $pdf->Cell($widths[6], 7, substr($a['tipo'] ?? 'General', 0, 8), 1, 0, 'L');
        
        $estadoColor = ['programada' => [79, 70, 229], 'en_progreso' => [245, 158, 11], 'completada' => [16, 185, 129], 'cancelada' => [100, 116, 139]];
        $color = $estadoColor[$a['estado']] ?? [100, 116, 139];
        $pdf->SetFillColor($color[0], $color[1], $color[2]);
        $pdf->Cell($widths[7], 7, str_replace('_', ' ', ucfirst($a['estado'])), 1, 0, 'C', 1);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Ln();
    }
    
    $pdf->Output('actividades_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=actividades_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th>ID</th><th>Nombre</th><th>Proyecto</th><th>Fecha</th><th>Hora</th><th>Lugar</th><th>Tipo</th><th>Estado</th>';
echo '</tr>';

foreach ($actividades as $a) {
    echo '<tr>';
    echo '<td>' . $a['id'] . '</td>';
    echo '<td>' . $a['nombre'] . '</td>';
    echo '<td>' . ($a['proyecto_nombre'] ?? 'Sin proyecto') . '</td>';
    echo '<td>' . $a['fecha'] . '</td>';
    echo '<td>' . ($a['hora'] ?? '') . '</td>';
    echo '<td>' . ($a['lugar'] ?? '') . '</td>';
    echo '<td>' . ($a['tipo'] ?? 'General') . '</td>';
    echo '<td>' . $a['estado'] . '</td>';
    echo '</tr>';
}

echo '</table>';
