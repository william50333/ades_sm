<?php
require_once 'app/bootstrap.php';

class DonanteController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('gestionar_donantes', 'index.php');
        
        $activo = $_GET['activo'] ?? null;
        $model = new Donante();
        $donantes = $model->getAll($activo);
        
        $stats = $model->getEstadisticas();
        
        $this->view('donantes/index', compact('donantes', 'stats', 'activo'));
    }
    
    public function crear() {
        $this->requireAuth();
        $this->requirePermission('gestionar_donantes');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'tipo_donante' => $_POST['tipo_donante'],
                'nombres' => $_POST['nombres'],
                'razon_social' => $_POST['razon_social'],
                'nit' => $_POST['nit'],
                'tipo_documento' => $_POST['tipo_documento'],
                'numero_documento' => $_POST['numero_documento'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'direccion' => $_POST['direccion'],
                'ciudad' => $_POST['ciudad'],
                'pais' => $_POST['pais'],
                'contacto_nombre' => $_POST['contacto_nombre'],
                'contacto_email' => $_POST['contacto_email'],
                'contacto_telefono' => $_POST['contacto_telefono'],
                'frecuencia_donacion' => $_POST['frecuencia_donacion'],
                'observaciones' => $_POST['observaciones'],
                'activo' => 1
            ];
            
            $model = new Donante();
            $id = $model->create($data);
            
            if ($id) {
                $this->flash('Donante registrado correctamente', 'success');
                $this->redirect('donantes/index.php');
            } else {
                $this->flash('Error al registrar donante', 'error');
            }
        }
        
        $this->view('donantes/crear');
    }
    
    public function editar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_donantes');
        
        $model = new Donante();
        $donante = $model->find($id);
        
        if (!$donante) {
            $this->flash('Donante no encontrado', 'error');
            $this->redirect('donantes/index.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'tipo_donante' => $_POST['tipo_donante'],
                'nombres' => $_POST['nombres'],
                'razon_social' => $_POST['razon_social'],
                'nit' => $_POST['nit'],
                'tipo_documento' => $_POST['tipo_documento'],
                'numero_documento' => $_POST['numero_documento'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'direccion' => $_POST['direccion'],
                'ciudad' => $_POST['ciudad'],
                'pais' => $_POST['pais'],
                'contacto_nombre' => $_POST['contacto_nombre'],
                'contacto_email' => $_POST['contacto_email'],
                'contacto_telefono' => $_POST['contacto_telefono'],
                'frecuencia_donacion' => $_POST['frecuencia_donacion'],
                'observaciones' => $_POST['observaciones']
            ];
            
            $model->update($id, $data);
            $this->flash('Donante actualizado correctamente', 'success');
            $this->redirect('donantes/index.php');
        }
        
        $this->view('donantes/editar', compact('donante'));
    }
    
    public function eliminar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_donantes');
        
        $model = new Donante();
        $model->update($id, ['activo' => 0]);
        
        $this->flash('Donante eliminado correctamente', 'success');
        $this->redirect('donantes/index.php');
    }
}

class DonacionController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('gestionar_donaciones', 'index.php');
        
        $estado = $_GET['estado'] ?? null;
        $model = new Donacion();
        $donaciones = $model->getAll($estado);
        
        $stats = $model->getEstadisticas();
        
        $donantes = (new Donante())->getAll(1);
        $proyectos = (new Proyecto())->getAll('activo');
        $programas = (new Programa())->all();
        
        $this->view('donaciones/index', compact('donaciones', 'stats', 'donantes', 'proyectos', 'programas', 'estado'));
    }
    
    public function crear() {
        $this->requireAuth();
        $this->requirePermission('gestionar_donaciones');
        
        $donantes = (new Donante())->getAll(1);
        $proyectos = (new Proyecto())->getAll('activo');
        $programas = (new Programa())->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'donante_id' => $_POST['donante_id'],
                'tipo' => $_POST['tipo'],
                'monto' => $_POST['monto'],
                'descripcion' => $_POST['descripcion'],
                'fecha' => $_POST['fecha'],
                'metodo_pago' => $_POST['metodo_pago'],
                'referencia' => $_POST['referencia'],
                'proyecto_id' => $_POST['proyecto_id'] ?: null,
                'programa_id' => $_POST['programa_id'] ?: null,
                'estado' => $_POST['estado'] ?? 'pendiente',
                'observacion' => $_POST['observacion']
            ];
            
            $model = new Donacion();
            $id = $model->create($data);
            
            if ($id) {
                $this->flash('Donación registrada correctamente', 'success');
                $this->redirect('donaciones/index.php');
            } else {
                $this->flash('Error al registrar donación', 'error');
            }
        }
        
        $this->view('donaciones/crear', compact('donantes', 'proyectos', 'programas'));
    }
    
    public function aprobar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_donaciones');
        
        $model = new Donacion();
        $model->update($id, ['estado' => 'confirmada']);
        
        $this->flash('Donación aprobada correctamente', 'success');
        $this->redirect('donaciones/index.php');
    }
    
    public function eliminar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_donaciones');
        
        $model = new Donacion();
        $model->update($id, ['estado' => 'cancelada']);
        
        $this->flash('Donación cancelada', 'success');
        $this->redirect('donaciones/index.php');
    }
}
