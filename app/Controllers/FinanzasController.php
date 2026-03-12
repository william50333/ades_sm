<?php
require_once 'app/bootstrap.php';

class FinanzasController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('gestionar_finanzas', 'index.php');
        
        $año = $_GET['año'] ?? date('Y');
        
        $model = new Transaccion();
        $transacciones = $model->getAll(['fecha_inicio' => "{$año}-01-01", 'fecha_fin' => "{$año}-12-31"]);
        $totales = $model->getTotales($año);
        $gastosPorCategoria = $model->getGastosPorCategoria($año);
        $ingresosPorCategoria = $model->getIngresosPorCategoria($año);
        
        $categoriasIngreso = (new CategoriaContable())->getByTipo('ingreso');
        $categoriasGasto = (new CategoriaContable())->getByTipo('gasto');
        $proyectos = (new Proyecto())->getAll('activo');
        $programas = (new Programa())->all();
        
        $this->view('finanzas/index', compact('transacciones', 'totales', 'gastosPorCategoria', 'ingresosPorCategoria', 'año', 'categoriasIngreso', 'categoriasGasto', 'proyectos', 'programas'));
    }
    
    public function crear() {
        $this->requireAuth();
        $this->requirePermission('gestionar_finanzas');
        
        $categoriasIngreso = (new CategoriaContable())->getByTipo('ingreso');
        $categoriasGasto = (new CategoriaContable())->getByTipo('gasto');
        $proyectos = (new Proyecto())->getAll('activo');
        $programas = (new Programa())->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'tipo' => $_POST['tipo'],
                'categoria_id' => $_POST['categoria_id'],
                'monto' => $_POST['monto'],
                'descripcion' => $_POST['descripcion'],
                'fecha' => $_POST['fecha'],
                'metodo_pago' => $_POST['metodo_pago'],
                'referencia' => $_POST['referencia'],
                'proyecto_id' => $_POST['proyecto_id'] ?: null,
                'programa_id' => $_POST['programa_id'] ?: null,
                'beneficiario_id' => $_POST['beneficiario_id'] ?: null,
                'proveedor_beneficiario' => $_POST['proveedor_beneficiario'],
                'estado' => 'aprobado',
                'usuario_aprueba_id' => $_SESSION['usuario_id'],
                'fecha_aprobacion' => date('Y-m-d H:i:s')
            ];
            
            $model = new Transaccion();
            $id = $model->create($data);
            
            if ($id) {
                $this->flash('Transacción registrada correctamente', 'success');
                $this->redirect('finanzas/index.php');
            } else {
                $this->flash('Error al registrar transacción', 'error');
            }
        }
        
        $this->view('finanzas/crear', compact('categoriasIngreso', 'categoriasGasto', 'proyectos', 'programas'));
    }
    
    public function aprobar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_finanzas');
        
        $model = new Transaccion();
        $model->update($id, [
            'estado' => 'aprobado',
            'usuario_aprueba_id' => $_SESSION['usuario_id'],
            'fecha_aprobacion' => date('Y-m-d H:i:s')
        ]);
        
        $this->flash('Transacción aprobada', 'success');
        $this->redirect('finanzas/index.php');
    }
    
    public function rechazar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_finanzas');
        
        $model = new Transaccion();
        $model->update($id, ['estado' => 'rechazado']);
        
        $this->flash('Transacción rechazada', 'success');
        $this->redirect('finanzas/index.php');
    }
    
    public function eliminar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_finanzas');
        
        $model = new Transaccion();
        $model->update($id, ['estado' => 'cancelado']);
        
        $this->flash('Transacción cancelada', 'success');
        $this->redirect('finanzas/index.php');
    }
    
    public function presupuesto() {
        $this->requireAuth();
        $this->requirePermission('gestionar_finanzas', 'index.php');
        
        $año = $_GET['año'] ?? date('Y');
        
        $presupuestos = (new Presupuesto())->getByAño($año);
        $resumen = (new Presupuesto())->getResumen($año);
        $categorias = (new CategoriaContable())->all();
        
        $this->view('finanzas/presupuesto', compact('presupuestos', 'resumen', 'año', 'categorias'));
    }
    
    public function crearPresupuesto() {
        $this->requireAuth();
        $this->requirePermission('gestionar_finanzas');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'proyecto_id' => $_POST['proyecto_id'] ?: null,
                'programa_id' => $_POST['programa_id'] ?: null,
                'año' => $_POST['año'],
                'mes' => $_POST['mes'] ?: null,
                'categoria_id' => $_POST['categoria_id'],
                'monto_presupuestado' => $_POST['monto_presupuestado'],
                'monto_ejecutado' => 0
            ];
            
            $model = new Presupuesto();
            $model->create($data);
            
            $this->flash('Presupuesto creado correctamente', 'success');
            $this->redirect('finanzas/presupuesto.php');
        }
    }
}
