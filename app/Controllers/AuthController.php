<?php
require_once 'app/bootstrap.php';

class AuthController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $this->flash('Por favor ingrese usuario y contraseña', 'error');
                $this->redirect('login.php');
            }
            
            $usuario = (new Usuario())->getByUsername($username);
            
            if (!$usuario || !password_verify($password, $usuario['password'])) {
                $this->flash('Credenciales incorrectas', 'error');
                $this->redirect('login.php');
            }
            
            if (!$usuario['activo']) {
                $this->flash('Usuario inactivo. Contacte al administrador', 'error');
                $this->redirect('login.php');
            }
            
            (new Usuario())->updateLastLogin($usuario['id']);
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];
            $_SESSION['rol_id'] = $usuario['rol_id'];
            $_SESSION['rol_nombre'] = $usuario['rol_nombre'];
            $_SESSION['permisos'] = (new Usuario())->getPermisos($usuario['rol_id']);
            
            $this->flash('Bienvenido ' . $usuario['username'], 'success');
            $this->redirect('index.php');
        }
        
        $this->view('auth/login');
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('login.php');
    }
    
    public function perfil() {
        $this->requireAuth();
        
        $usuario = (new Usuario())->getWithRole($_SESSION['usuario_id']);
        $this->view('auth/perfil', compact('usuario'));
    }
    
    public function cambiarPassword() {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $passwordActual = $_POST['password_actual'] ?? '';
            $passwordNuevo = $_POST['password_nuevo'] ?? '';
            $passwordConfirmar = $_POST['password_confirmar'] ?? '';
            
            $usuario = (new Usuario())->find($_SESSION['usuario_id']);
            
            if (!password_verify($passwordActual, $usuario['password'])) {
                $this->flash('La contraseña actual es incorrecta', 'error');
                $this->redirect('perfil.php');
            }
            
            if ($passwordNuevo !== $passwordConfirmar) {
                $this->flash('Las contraseñas no coinciden', 'error');
                $this->redirect('perfil.php');
            }
            
            if (strlen($passwordNuevo) < 6) {
                $this->flash('La contraseña debe tener al menos 6 caracteres', 'error');
                $this->redirect('perfil.php');
            }
            
            (new Usuario())->updatePassword($_SESSION['usuario_id'], $passwordNuevo);
            $this->flash('Contraseña actualizada correctamente', 'success');
            $this->redirect('perfil.php');
        }
    }
}
