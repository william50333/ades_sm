<?php
require_once 'app/bootstrap.php';

class InventarioController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('gestionar_inventario', 'index.php');
        
        $filtros = [
            'categoria_id' => $_GET['categoria_id'] ?? null,
            'estado' => $_GET['estado'] ?? null,
            'busqueda' => $_GET['busqueda'] ?? null
        ];
        
        $model = new Inventario();
        $items = $model->getAll($filtros);
        $stats = $model->getEstadisticas();
        $stockBajo = $model->getConStockBajo();
        
        $categorias = (new CategoriaInventario())->all();
        
        $this->view('inventario/index', compact('items', 'stats', 'stockBajo', 'categorias', 'filtros'));
    }
    
    public function crear() {
        $this->requireAuth();
        $this->requirePermission('gestionar_inventario');
        
        $categorias = (new CategoriaInventario())->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigo = $_POST['codigo'] ?: 'INV-' . time();
            
            $existing = (new Inventario())->getByCodigo($codigo);
            if ($existing) {
                $this->flash('El código ya existe', 'error');
                $this->redirect('inventario/crear.php');
            }
            
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'categoria_id' => $_POST['categoria_id'],
                'codigo' => $codigo,
                'unidad_medida' => $_POST['unidad_medida'],
                'cantidad_minima' => $_POST['cantidad_minima'] ?: 0,
                'cantidad_actual' => $_POST['cantidad_actual'] ?: 0,
                'ubicacion' => $_POST['ubicacion'],
                'estado' => 'disponible',
                'fecha_adquisicion' => $_POST['fecha_adquisicion'],
                'costo_unitario' => $_POST['costo_unitario'] ?: 0,
                'proveedor' => $_POST['proveedor'],
                'observaciones' => $_POST['observaciones']
            ];
            
            $model = new Inventario();
            $id = $model->create($data);
            
            if ($id && $data['cantidad_actual'] > 0) {
                (new MovimientoInventario())->registrarMovimiento($id, 'entrada', $data['cantidad_actual'], 'Inventario inicial');
            }
            
            $this->flash('Item registrado correctamente', 'success');
            $this->redirect('inventario/index.php');
        }
        
        $this->view('inventario/crear', compact('categorias'));
    }
    
    public function editar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_inventario');
        
        $model = new Inventario();
        $item = $model->find($id);
        
        if (!$item) {
            $this->flash('Item no encontrado', 'error');
            $this->redirect('inventario/index.php');
        }
        
        $categorias = (new CategoriaInventario())->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'categoria_id' => $_POST['categoria_id'],
                'unidad_medida' => $_POST['unidad_medida'],
                'cantidad_minima' => $_POST['cantidad_minima'] ?: 0,
                'ubicacion' => $_POST['ubicacion'],
                'estado' => $_POST['estado'],
                'costo_unitario' => $_POST['costo_unitario'] ?: 0,
                'proveedor' => $_POST['proveedor'],
                'observaciones' => $_POST['observaciones']
            ];
            
            $model->update($id, $data);
            $this->flash('Item actualizado correctamente', 'success');
            $this->redirect('inventario/index.php');
        }
        
        $this->view('inventario/editar', compact('item', 'categorias'));
    }
    
    public function movimiento($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_inventario');
        
        $item = (new Inventario())->find($id);
        $proyectos = (new Proyecto())->getAll('activo');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo = $_POST['tipo'];
            $cantidad = (int)$_POST['cantidad'];
            $motivo = $_POST['motivo'];
            $proyectoId = $_POST['proyecto_id'] ?: null;
            
            try {
                (new MovimientoInventario())->registrarMovimiento($id, $tipo, $cantidad, $motivo, $proyectoId);
                $this->flash('Movimiento registrado correctamente', 'success');
            } catch (Exception $e) {
                $this->flash($e->getMessage(), 'error');
            }
            
            $this->redirect('inventario/index.php');
        }
        
        $this->view('inventario/movimiento', compact('item', 'proyectos'));
    }
    
    public function verMovimientos($id) {
        $this->requireAuth();
        
        $item = (new Inventario())->find($id);
        $movimientos = (new MovimientoInventario())->getByInventario($id);
        
        $this->view('inventario/movimientos', compact('item', 'movimientos'));
    }
    
    public function eliminar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_inventario');
        
        (new Inventario())->update($id, ['estado' => 'baja']);
        
        $this->flash('Item dado de baja', 'success');
        $this->redirect('inventario/index.php');
    }
}

class CalendarioController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('gestionar_calendario', 'index.php');
        
        $mes = $_GET['mes'] ?? date('m');
        $año = $_GET['año'] ?? date('Y');
        
        $inicio = "{$año}-{$mes}-01";
        $fin = date("Y-m-t", strtotime($inicio));
        
        $model = new Evento();
        $eventos = $model->getByRango($inicio, $fin);
        
        $proyectos = (new Proyecto())->getAll('activo');
        $programas = (new Programa())->all();
        
        $this->view('calendario/index', compact('eventos', 'mes', 'año', 'proyectos', 'programas'));
    }
    
    public function crear() {
        $this->requireAuth();
        $this->requirePermission('gestionar_calendario');
        
        $proyectos = (new Proyecto())->getAll('activo');
        $programas = (new Programa())->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'] . ' ' . ($_POST['hora_inicio'] ?? '00:00:00'),
                'fecha_fin' => $_POST['fecha_fin'] . ' ' . ($_POST['hora_fin'] ?? '23:59:59'),
                'tipo' => $_POST['tipo'],
                'lugar' => $_POST['lugar'],
                'proyecto_id' => $_POST['proyecto_id'] ?: null,
                'programa_id' => $_POST['programa_id'] ?: null,
                'color' => $_POST['color'],
                'recordatorio' => $_POST['recordatorio'],
                'responsable_id' => $_POST['responsable_id'] ?: null,
                'creado_por_id' => $_SESSION['usuario_id'],
                'estado' => 'programado'
            ];
            
            $model = new Evento();
            $id = $model->create($data);
            
            if ($id) {
                $this->flash('Evento creado correctamente', 'success');
                $this->redirect('calendario/index.php');
            } else {
                $this->flash('Error al crear evento', 'error');
            }
        }
        
        $this->view('calendario/crear', compact('proyectos', 'programas'));
    }
    
    public function actualizarEstado($id, $estado) {
        $this->requireAuth();
        $this->requirePermission('gestionar_calendario');
        
        $model = new Evento();
        $model->update($id, ['estado' => $estado]);
        
        $this->flash('Estado actualizado', 'success');
        $this->redirect('calendario/index.php');
    }
    
    public function eliminar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_calendario');
        
        (new Evento())->delete($id);
        
        $this->flash('Evento eliminado', 'success');
        $this->redirect('calendario/index.php');
    }
}
