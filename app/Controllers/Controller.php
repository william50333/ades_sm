<?php
class Controller {
    protected $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    protected function view($view, $data = []) {
        extract($data);
        $viewPath = "app/Views/{$view}.php";
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("Vista no encontrada: {$view}");
        }
    }
    
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function flash($message, $type = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    }
    
    protected function requireAuth() {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('login.php');
        }
    }
    
    protected function hasPermission($permiso) {
        if (!isset($_SESSION['permisos']) || !in_array($permiso, $_SESSION['permisos'])) {
            return false;
        }
        return true;
    }
    
    protected function requirePermission($permiso, $redirectTo = 'index.php') {
        if (!$this->hasPermission($permiso)) {
            $this->flash('No tienes permiso para realizar esta acción', 'error');
            $this->redirect($redirectTo);
        }
    }
}
