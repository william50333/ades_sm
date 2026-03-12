<?php
require_once 'app/bootstrap.php';

class DashboardController extends Controller {
    public function index() {
        $this->requireAuth();
        
        $stats = [];
        
        $personas = new Persona();
        $stats['total_personas'] = $personas->count();
        
        $proyectos = new Proyecto();
        $stats['total_proyectos'] = $proyectos->count();
        $stats['proyectos_activos'] = $proyectos->count("estado = 'activo'");
        
        $actividades = new Actividad();
        $stats['total_actividades'] = $actividades->count();
        
        $participantes = new Participante();
        $stats['total_participantes'] = $participantes->count();
        
        $beneficiario = new Beneficiario();
        $beneficiarioStats = $beneficiario->getEstadisticas();
        $stats['beneficiarios_activos'] = $beneficiarioStats['activos'];
        
        $voluntario = new Voluntario();
        $voluntarioStats = $voluntario->getEstadisticas();
        $stats['voluntarios_activos'] = $voluntarioStats['activos'];
        $stats['horas_voluntarios'] = $voluntarioStats['horas_mes'];
        
        $donacion = new Donacion();
        $donacionStats = $donacion->getEstadisticas();
        $stats['donaciones_total'] = $donacionStats['total_recibidas'];
        
        $transaccion = new Transaccion();
        $finanzasStats = $transaccion->getTotales();
        $stats['ingresos'] = $finanzasStats['ingreso'];
        $stats['gastos'] = $finanzasStats['gasto'];
        $stats['balance'] = $finanzasStats['balance'];
        
        $inventario = new Inventario();
        $inventarioStats = $inventario->getEstadisticas();
        $stats['items_inventario'] = $inventarioStats['total_items'];
        $stats['valor_inventario'] = $inventarioStats['total_valor'];
        
        $evento = new Evento();
        $proximosEventos = $evento->getProximos(7);
        
        $this->view('dashboard/index', [
            'stats' => $stats,
            'proximosEventos' => $proximosEventos,
            'beneficiarioStats' => $beneficiarioStats,
            'donacionStats' => $donacionStats
        ]);
    }
}
