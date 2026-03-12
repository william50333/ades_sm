<?php
require_once 'app/bootstrap.php';

class VoluntarioController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('gestionar_voluntarios', 'index.php');
        
        $estado = $_GET['estado'] ?? null;
        $model = new Voluntario();
        $voluntarios = $model->getAll($estado);
        
        $stats = $model->getEstadisticas();
        
        $this->view('voluntarios/index', compact('voluntarios', 'stats', 'estado'));
    }
    
    public function crear() {
        $this->requireAuth();
        $this->requirePermission('gestionar_voluntarios');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombres' => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'tipo_documento' => $_POST['tipo_documento'],
                'numero_documento' => $_POST['numero_documento'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'fecha_nacimiento' => $_POST['fecha_nacimiento'],
                'profesion' => $_POST['profesion'],
                'disponibilidad' => $_POST['disponibilidad'],
                'habilidades' => $_POST['habilidades'],
                'experiencia' => $_POST['experiencia'],
                'horas_mes' => $_POST['horas_mes'] ?: 0,
                'fecha_ingreso' => $_POST['fecha_ingreso'],
                'estado' => 'activo',
                'observaciones' => $_POST['observaciones']
            ];
            
            $model = new Voluntario();
            $id = $model->create($data);
            
            if ($id) {
                $this->flash('Voluntario registrado correctamente', 'success');
                $this->redirect('voluntarios/index.php');
            } else {
                $this->flash('Error al registrar voluntario', 'error');
            }
        }
        
        $this->view('voluntarios/crear');
    }
    
    public function editar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_voluntarios');
        
        $model = new Voluntario();
        $voluntario = $model->find($id);
        
        if (!$voluntario) {
            $this->flash('Voluntario no encontrado', 'error');
            $this->redirect('voluntarios/index.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombres' => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'tipo_documento' => $_POST['tipo_documento'],
                'numero_documento' => $_POST['numero_documento'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'fecha_nacimiento' => $_POST['fecha_nacimiento'],
                'profesion' => $_POST['profesion'],
                'disponibilidad' => $_POST['disponibilidad'],
                'habilidades' => $_POST['habilidades'],
                'experiencia' => $_POST['experiencia'],
                'horas_mes' => $_POST['horas_mes'] ?: 0,
                'estado' => $_POST['estado'],
                'observaciones' => $_POST['observaciones']
            ];
            
            $model->update($id, $data);
            $this->flash('Voluntario actualizado correctamente', 'success');
            $this->redirect('voluntarios/index.php');
        }
        
        $this->view('voluntarios/editar', compact('voluntario'));
    }
    
    public function eliminar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_voluntarios');
        
        $model = new Voluntario();
        $model->update($id, ['estado' => 'egresado', 'motivo_egreso' => $_POST['motivo'] ?? 'Eliminado']);
        
        $this->flash('Voluntario egresado correctamente', 'success');
        $this->redirect('voluntarios/index.php');
    }
    
    public function registrarHoras($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_voluntarios');
        
        $voluntario = (new Voluntario())->find($id);
        $proyectos = (new Proyecto())->getAll('activo');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'voluntario_id' => $id,
                'proyecto_id' => $_POST['proyecto_id'] ?: null,
                'actividad' => $_POST['actividad'],
                'horas' => $_POST['horas'],
                'fecha' => $_POST['fecha'],
                'descripcion' => $_POST['descripcion'],
                'usuario_registra_id' => $_SESSION['usuario_id']
            ];
            
            $horasModel = new HorasVoluntario();
            $horasModel->create($data);
            
            $this->flash('Horas registradas correctamente', 'success');
            $this->redirect('voluntarios/index.php');
        }
        
        $this->view('voluntarios/registrar_horas', compact('voluntario', 'proyectos'));
    }
    
    public function verHoras($id) {
        $this->requireAuth();
        
        $voluntario = (new Voluntario())->find($id);
        $horas = (new HorasVoluntario())->getByVoluntario($id);
        $totalHoras = (new HorasVoluntario())->getTotalByVoluntario($id);
        
        $this->view('voluntarios/ver_horas', compact('voluntario', 'horas', 'totalHoras'));
    }
}
