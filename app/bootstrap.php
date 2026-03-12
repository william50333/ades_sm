<?php
session_start();

define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', '/ong_management');

require_once ROOT_PATH . '/app/Core/Database.php';
require_once ROOT_PATH . '/app/Models/Model.php';
require_once ROOT_PATH . '/app/Controllers/Controller.php';
require_once ROOT_PATH . '/app/Models/Usuario.php';
require_once ROOT_PATH . '/app/Models/Entidades.php';
require_once ROOT_PATH . '/app/Models/Beneficiario.php';
require_once ROOT_PATH . '/app/Models/Finanza.php';
require_once ROOT_PATH . '/app/Models/Inventario.php';

function autoload($className) {
    $paths = [
        ROOT_PATH . '/app/Models/' . $className . '.php',
        ROOT_PATH . '/app/Controllers/' . $className . '.php',
        ROOT_PATH . '/app/Core/' . $className . '.php',
        ROOT_PATH . '/app/Helpers/' . $className . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
}

spl_autoload_register('autoload');

function config($key, $default = null) {
    static $config = null;
    
    if ($config === null) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT clave, valor FROM configuracion");
        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            $config[$row['clave']] = $row['valor'];
        }
    }
    
    return $config[$key] ?? $default;
}

function flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function old($key) {
    return $_POST[$key] ?? '';
}

function auth() {
    return isset($_SESSION['usuario_id']) ? $_SESSION : null;
}

function tienePermiso($permiso) {
    return isset($_SESSION['permisos']) && in_array($permiso, $_SESSION['permisos']);
}

function base_url($path = '') {
    static $base = null;
    
    if ($base === null) {
        $base = defined('BASE_URL') ? BASE_URL : '/ong_management';
    }
    
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    return $protocol . '://' . $host . $base . ($path ? '/' . ltrim($path, '/') : '');
}

function redirect($path = '') {
    if (empty($path)) {
        $path = 'index.php';
    }
    
    if (strpos($path, 'http') === 0 || strpos($path, '//') === 0) {
        $url = $path;
    } elseif ($path[0] === '/') {
        $url = base_url(ltrim($path, '/'));
    } else {
        $url = base_url($path);
    }
    
    header('Location: ' . $url);
    exit;
}
