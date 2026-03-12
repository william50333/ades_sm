<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

if (!auth()) { redirect('login.php'); }
if (!tienePermiso('gestionar_proyectos')) { redirect('index.php'); }

$id = $_GET['id'] ?? 0;
$format = $_GET['format'] ?? 'excel';

$db = Database::getInstance()->getConnection();

$stmt = $db->prepare("SELECT p.*, per.nombres as responsable_nombre, per.apellidos as responsable_apellido
                      FROM proyectos p 
                      LEFT JOIN personas per ON p.responsable_id = per.id
                      WHERE p.id = ?");
$stmt->execute([$id]);
$proyecto = $stmt->fetch();

if (!$proyecto) {
    echo 'Proyecto no encontrado';
    exit;
}

$presupuesto = floatval($proyecto['presupuesto']);
$fondos = floatval($proyecto['fondos']);

$stmt = $db->prepare("SELECT 
    COUNT(*) as total_actividades,
    SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as completadas,
    SUM(CASE WHEN estado = 'en_progreso' THEN 1 ELSE 0 END) as en_progreso,
    SUM(CASE WHEN estado = 'programada' THEN 1 ELSE 0 END) as programadas,
    COALESCE(SUM(costo), 0) as costo_total
    FROM actividades WHERE proyecto_id = ?");
$stmt->execute([$id]);
$avanceData = $stmt->fetch();
$avanceTecnico = $avanceData['total_actividades'] > 0 
    ? round(($avanceData['completadas'] / $avanceData['total_actividades']) * 100) 
    : 0;
$costoActividades = floatval($avanceData['costo_total']);
$presupuestoRestante = $presupuesto - $costoActividades;

$stmt = $db->prepare("SELECT * FROM actividades WHERE proyecto_id = ? ORDER BY fecha DESC, hora DESC");
$stmt->execute([$id]);
$actividades = $stmt->fetchAll();

if ($format === 'pdf') {
    require_once ROOT_PATH . '/vendor/tecnickcom/tcpdf/tcpdf.php';
    
    class MYPDF extends TCPDF {
        public function Header() {
            $this->SetFont('helvetica', 'B', 16);
            $this->Cell(0, 15, 'ONG Gestión', 0, true, 'L', 0);
            $this->SetFont('helvetica', '', 10);
            $this->Cell(0, 10, 'Detalle del Proyecto', 0, true, 'L', 0);
            $this->Ln(5);
        }
        
        public function Footer() {
            $this->SetY(-15);
            $this->SetFont('helvetica', 'I', 8);
            $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . ' de ' . $this->getAliasNbPages(), 0, false, 'C');
        }
    }
    
    $pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('ONG Gestión');
    $pdf->SetAuthor('ONG Gestión');
    $pdf->SetTitle('Proyecto: ' . $proyecto['nombre']);
    $pdf->SetMargins(10, 40, 10);
    $pdf->AddPage();
    
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, $proyecto['nombre'], 0, true, 'L');
    
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 8, 'Información General', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->SetFillColor(245, 245, 245);
    $pdf->Cell(60, 8, 'Estado:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, ucfirst($proyecto['estado']), 1, 1, 'L');
    $pdf->Cell(60, 8, 'Responsable:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, $proyecto['responsable_nombre'] . ' ' . $proyecto['responsable_apellido'], 1, 1, 'L');
    $pdf->Cell(60, 8, 'Fecha de Inicio:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, date('d/m/Y', strtotime($proyecto['fecha_inicio'])), 1, 1, 'L');
    $pdf->Cell(60, 8, 'Fecha de Fin:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, date('d/m/Y', strtotime($proyecto['fecha_fin'])), 1, 1, 'L');
    
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 8, 'Información Financiera', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $pdf->Cell(60, 8, 'Presupuesto:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, '$' . number_format($proyecto['presupuesto'], 2), 1, 1, 'R');
    $pdf->Cell(60, 8, 'Fondos Recibidos:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, '$' . number_format($proyecto['fondos'], 2), 1, 1, 'R');
    $pdf->Cell(60, 8, 'Invertido en Actividades:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, '$' . number_format($costoActividades, 2), 1, 1, 'R');
    $pdf->Cell(60, 8, 'Presupuesto Restante:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, '$' . number_format($presupuestoRestante, 2), 1, 1, 'R');
    
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 8, 'Avance del Proyecto', 0, true, 'L');
    $pdf->SetFont('helvetica', '', 10);
    
    $avanceFinanciero = $presupuesto > 0 ? round(($fondos / $presupuesto) * 100) : 0;
    $pdf->Cell(60, 8, 'Avance Financiero:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, $avanceFinanciero . '%', 1, 1, 'R');
    $pdf->Cell(60, 8, 'Avance Técnico:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, $avanceTecnico . '%', 1, 1, 'R');
    $pdf->Cell(60, 8, 'Total Actividades:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, $avanceData['total_actividades'], 1, 1, 'R');
    $pdf->Cell(60, 8, 'Completadas:', 1, 0, 'L', 1);
    $pdf->Cell(130, 8, $avanceData['completadas'], 1, 1, 'R');
    
    if (!empty($proyecto['descripcion'])) {
        $pdf->Ln(5);
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->Cell(0, 8, 'Descripción', 0, true, 'L');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->MultiCell(0, 8, $proyecto['descripcion'], 1, 'L');
    }
    
    if (!empty($actividades)) {
        $pdf->Ln(5);
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->Cell(0, 8, 'Actividades', 0, true, 'L');
        
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->SetFillColor(79, 70, 229);
        $pdf->SetTextColor(255, 255, 255);
        
        $headers = ['Nombre', 'Fecha', 'Estado', 'Costo'];
        $widths = [80, 30, 40, 40];
        
        foreach ($headers as $i => $header) {
            $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetTextColor(0, 0, 0);
        
        foreach ($actividades as $a) {
            $pdf->Cell($widths[0], 7, substr($a['nombre'], 0, 35), 1, 0, 'L');
            $pdf->Cell($widths[1], 7, date('d/m/Y', strtotime($a['fecha'])), 1, 0, 'C');
            $pdf->Cell($widths[2], 7, str_replace('_', ' ', $a['estado']), 1, 0, 'C');
            $pdf->Cell($widths[3], 7, '$' . number_format($a['costo'] ?? 0, 2), 1, 0, 'R');
            $pdf->Ln();
        }
        
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->Cell(150, 8, 'Total Invertido:', 1, 0, 'R', 1);
        $pdf->Cell(40, 8, '$' . number_format($costoActividades, 2), 1, 0, 'R', 1);
    }
    
    $pdf->Output('proyecto_' . $proyecto['id'] . '_' . date('Ymd') . '.pdf', 'D');
    exit;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=proyecto_' . $proyecto['id'] . '_' . date('Ymd') . '.xls');
header('Pragma: no-cache');
header('Expires: 0');

echo '<table border="1">';
echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
echo '<th colspan="2" style="text-align:center;">INFORMACIÓN DEL PROYECTO</th>';
echo '</tr>';
echo '<tr><th>Nombre:</th><td>' . $proyecto['nombre'] . '</td></tr>';
echo '<tr><th>Estado:</th><td>' . ucfirst($proyecto['estado']) . '</td></tr>';
echo '<tr><th>Responsable:</th><td>' . $proyecto['responsable_nombre'] . ' ' . $proyecto['responsable_apellido'] . '</td></tr>';
echo '<tr><th>Fecha Inicio:</th><td>' . date('d/m/Y', strtotime($proyecto['fecha_inicio'])) . '</td></tr>';
echo '<tr><th>Fecha Fin:</th><td>' . date('d/m/Y', strtotime($proyecto['fecha_fin'])) . '</td></tr>';
echo '<tr><th>Presupuesto:</th><td>$' . number_format($proyecto['presupuesto'], 2) . '</td></tr>';
echo '<tr><th>Fondos Recibidos:</th><td>$' . number_format($proyecto['fondos'], 2) . '</td></tr>';
echo '<tr><th>Invertido en Actividades:</th><td>$' . number_format($costoActividades, 2) . '</td></tr>';
echo '<tr><th>Presupuesto Restante:</th><td>$' . number_format($presupuestoRestante, 2) . '</td></tr>';

$avanceFinanciero = $presupuesto > 0 ? round(($fondos / $presupuesto) * 100) : 0;
echo '<tr><th>Avance Financiero:</th><td>' . $avanceFinanciero . '%</td></tr>';
echo '<tr><th>Avance Técnico:</th><td>' . $avanceTecnico . '%</td></tr>';
echo '<tr><th>Total Actividades:</th><td>' . $avanceData['total_actividades'] . '</td></tr>';
echo '<tr><th>Completadas:</th><td>' . $avanceData['completadas'] . '</td></tr>';

if (!empty($proyecto['descripcion'])) {
    echo '<tr><th>Descripción:</th><td>' . $proyecto['descripcion'] . '</td></tr>';
}

echo '</table>';

if (!empty($actividades)) {
    echo '<br><table border="1">';
    echo '<tr style="background:#4f46e5;color:white;font-weight:bold;">';
    echo '<th>Nombre</th><th>Fecha</th><th>Estado</th><th>Costo</th>';
    echo '</tr>';
    
    foreach ($actividades as $a) {
        echo '<tr>';
        echo '<td>' . $a['nombre'] . '</td>';
        echo '<td>' . date('d/m/Y', strtotime($a['fecha'])) . '</td>';
        echo '<td>' . str_replace('_', ' ', $a['estado']) . '</td>';
        echo '<td>$' . number_format($a['costo'] ?? 0, 2) . '</td>';
        echo '</tr>';
    }
    
    echo '<tr style="font-weight:bold;">';
    echo '<td colspan="3">Total Invertido:</td>';
    echo '<td>$' . number_format($costoActividades, 2) . '</td>';
    echo '</tr>';
    echo '</table>';
}
