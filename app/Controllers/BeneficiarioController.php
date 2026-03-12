<?php
require_once 'app/bootstrap.php';

class BeneficiarioController extends Controller {
    public function index() {
        $this->requireAuth();
        $this->requirePermission('gestionar_beneficiarios', 'index.php');
        
        $estado = $_GET['estado'] ?? null;
        $model = new Beneficiario();
        $beneficiarios = $model->getAll($estado);
        
        $programas = (new Programa())->all();
        
        $this->view('beneficiarios/index', compact('beneficiarios', 'estado', 'programas'));
    }
    
    public function crear() {
        $this->requireAuth();
        $this->requirePermission('gestionar_beneficiarios');
        
        $programas = (new Programa())->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombres' => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'tipo_documento' => $_POST['tipo_documento'],
                'numero_documento' => $_POST['numero_documento'],
                'fecha_nacimiento' => $_POST['fecha_nacimiento'],
                'genero' => $_POST['genero'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'direccion' => $_POST['direccion'],
                'barrio' => $_POST['barrio'],
                'ciudad' => $_POST['ciudad'],
                'tipo_beneficiario' => $_POST['tipo_beneficiario'],
                'condicion_especial' => $_POST['condicion_especial'],
                'ingresos_familiar' => $_POST['ingresos_familiar'] ?: 0,
                'num_integrantes_familia' => $_POST['num_integrantes_familia'] ?: 1,
                'programa_id' => $_POST['programa_id'] ?: null,
                'fecha_ingreso' => $_POST['fecha_ingreso'],
                'estado' => 'activo',
                'observaciones' => $_POST['observaciones']
            ];
            
            $model = new Beneficiario();
            $id = $model->create($data);
            
            if ($id) {
                $this->flash('Beneficiario registrado correctamente', 'success');
                $this->redirect('beneficiarios/index.php');
            } else {
                $this->flash('Error al registrar beneficiario', 'error');
            }
        }
        
        $this->view('beneficiarios/crear', compact('programas'));
    }
    
    public function editar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_beneficiarios');
        
        $model = new Beneficiario();
        $beneficiario = $model->find($id);
        
        if (!$beneficiario) {
            $this->flash('Beneficiario no encontrado', 'error');
            $this->redirect('beneficiarios/index.php');
        }
        
        $programas = (new Programa())->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombres' => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'tipo_documento' => $_POST['tipo_documento'],
                'numero_documento' => $_POST['numero_documento'],
                'fecha_nacimiento' => $_POST['fecha_nacimiento'],
                'genero' => $_POST['genero'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'direccion' => $_POST['direccion'],
                'barrio' => $_POST['barrio'],
                'ciudad' => $_POST['ciudad'],
                'tipo_beneficiario' => $_POST['tipo_beneficiario'],
                'condicion_especial' => $_POST['condicion_especial'],
                'ingresos_familiar' => $_POST['ingresos_familiar'] ?: 0,
                'num_integrantes_familia' => $_POST['num_integrantes_familia'] ?: 1,
                'programa_id' => $_POST['programa_id'] ?: null,
                'estado' => $_POST['estado'],
                'observaciones' => $_POST['observaciones']
            ];
            
            $model->update($id, $data);
            $this->flash('Beneficiario actualizado correctamente', 'success');
            $this->redirect('beneficiarios/index.php');
        }
        
        $this->view('beneficiarios/editar', compact('beneficiario', 'programas'));
    }
    
    public function eliminar($id) {
        $this->requireAuth();
        $this->requirePermission('gestionar_beneficiarios');
        
        $model = new Beneficiario();
        $model->delete($id);
        
        $this->flash('Beneficiario eliminado correctamente', 'success');
        $this->redirect('beneficiarios/index.php');
    }
    
    public function ver($id) {
        $this->requireAuth();
        
        $model = new Beneficiario();
        $beneficiario = $model->find($id);
        
        if (!$beneficiario) {
            $this->flash('Beneficiario no encontrado', 'error');
            $this->redirect('beneficiarios/index.php');
        }
        
        $this->view('beneficiarios/ver', compact('beneficiario'));
    }
    
    public function exportar() {
        $this->requireAuth();
        $this->requirePermission('gestionar_beneficiarios');
        
        $model = new Beneficiario();
        $beneficiarios = $model->getAll();
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename=beneficiarios_' . date('Ymd') . '.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nombres', 'Apellidos', 'Tipo Doc', 'Número Doc', 'Teléfono', 'Ciudad', 'Tipo', 'Estado', 'Fecha Ingreso']);
        
        foreach ($beneficiarios as $b) {
            fputcsv($output, [
                $b['id'], $b['nombres'], $b['apellidos'], $b['tipo_documento'], 
                $b['numero_documento'], $b['telefono'], $b['ciudad'], 
                $b['tipo_beneficiario'], $b['estado'], $b['fecha_ingreso']
            ]);
        }
        
        fclose($output);
        exit;
    }
}
