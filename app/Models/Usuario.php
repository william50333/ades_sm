<?php
class Usuario extends Model {
    protected $table = 'usuarios';
    
    public function getByUsername($username) {
        $stmt = $this->db->prepare("SELECT u.*, r.nombre as rol_nombre FROM {$this->table} u JOIN roles r ON u.rol_id = r.id WHERE u.username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
    public function getByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    public function getWithRole($id) {
        $stmt = $this->db->prepare("SELECT u.*, r.nombre as rol_nombre FROM {$this->table} u JOIN roles r ON u.rol_id = r.id WHERE u.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getAllWithRoles() {
        $stmt = $this->db->query("SELECT u.*, r.nombre as rol_nombre, p.nombres as persona_nombre, p.apellidos as persona_apellidos 
                                   FROM {$this->table} u 
                                   LEFT JOIN roles r ON u.rol_id = r.id 
                                   LEFT JOIN personas p ON u.persona_id = p.id
                                   ORDER BY u.created_at DESC");
        return $stmt->fetchAll();
    }
    
    public function getPermisos($rolId) {
        $stmt = $this->db->prepare("SELECT p.nombre FROM permisos p 
                                   JOIN rol_permisos rp ON p.id = rp.permiso_id 
                                   WHERE rp.rol_id = ?");
        $stmt->execute([$rolId]);
        $result = $stmt->fetchAll();
        return array_column($result, 'nombre');
    }
    
    public function updateLastLogin($id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET ultimo_login = NOW() WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function createUsuario($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }
    
    public function updatePassword($id, $newPassword) {
        $password = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($id, ['password' => $password]);
    }
}

class Rol extends Model {
    protected $table = 'roles';
    
    public function getAllWithPermissions() {
        $stmt = $this->db->query("SELECT r.*, 
                                   (SELECT GROUP_CONCAT(p.nombre) FROM permisos p 
                                    JOIN rol_permisos rp ON p.id = rp.permiso_id 
                                    WHERE rp.rol_id = r.id) as permisos
                                   FROM {$this->table} r");
        return $stmt->fetchAll();
    }
}

class Permiso extends Model {
    protected $table = 'permisos';
    
    public function getByModule($modulo) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE modulo = ?");
        $stmt->execute([$modulo]);
        return $stmt->fetchAll();
    }
}
